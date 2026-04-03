/**
 * Main Thread Optimizations
 * Reduces main-thread blocking by optimizing event handlers and DOM operations
 */

(function() {
    'use strict';

    // Throttle function for scroll/resize events
    function throttle(func, wait) {
        var timeout;
        return function() {
            var context = this, args = arguments;
            if (!timeout) {
                timeout = setTimeout(function() {
                    timeout = null;
                    func.apply(context, args);
                }, wait);
            }
        };
    }

    // Debounce function for expensive operations
    function debounce(func, wait, immediate) {
        var timeout;
        return function() {
            var context = this, args = arguments;
            var later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            var callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    // Optimize custom cursor with requestAnimationFrame
    if (document.querySelector('.custom-cursor')) {
        var cursor = document.querySelector('.custom-cursor__cursor');
        var cursorinner = document.querySelector('.custom-cursor__cursor-two');
        var links = document.querySelectorAll('a');
        
        var rafId = null;
        var mouseX = 0, mouseY = 0;
        var cursorX = 0, cursorY = 0;
        var innerX = 0, innerY = 0;
        
        // Use requestAnimationFrame for smooth cursor updates
        function updateCursor() {
            // Smooth interpolation for cursor
            cursorX += (mouseX - cursorX) * 0.15;
            cursorY += (mouseY - cursorY) * 0.15;
            
            cursor.style.transform = 'translate3d(calc(' + cursorX + 'px - 50%), calc(' + cursorY + 'px - 50%), 0)';
            cursorinner.style.left = mouseX + 'px';
            cursorinner.style.top = mouseY + 'px';
            
            rafId = requestAnimationFrame(updateCursor);
        }
        
        // Throttled mousemove handler
        var mousemoveHandler = throttle(function(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
            
            if (!rafId) {
                rafId = requestAnimationFrame(updateCursor);
            }
        }, 16); // ~60fps
        
        // Use passive listeners for better performance
        document.addEventListener('mousemove', mousemoveHandler, { passive: true });
        
        document.addEventListener('mousedown', function() {
            cursor.classList.add('click');
            cursorinner.classList.add('custom-cursor__innerhover');
        }, { passive: true });
        
        document.addEventListener('mouseup', function() {
            cursor.classList.remove('click');
            cursorinner.classList.remove('custom-cursor__innerhover');
        }, { passive: true });

        // Optimize link hover handlers - use event delegation
        document.addEventListener('mouseover', function(e) {
            if (e.target.tagName === 'A' || e.target.closest('a')) {
                cursor.classList.add('custom-cursor__hover');
            }
        }, { passive: true });
        
        document.addEventListener('mouseout', function(e) {
            if (e.target.tagName === 'A' || e.target.closest('a')) {
                cursor.classList.remove('custom-cursor__hover');
            }
        }, { passive: true });
    }

    // Optimize scroll handlers - throttle all scroll events
    var scrollHandlers = [];
    
    function addScrollHandler(handler, throttleMs) {
        var throttled = throttle(handler, throttleMs || 16);
        scrollHandlers.push(throttled);
        window.addEventListener('scroll', throttled, { passive: true });
    }
    
    // Expose for use in other scripts
    window.optimizedScroll = {
        add: addScrollHandler
    };

    // Polyfill for requestIdleCallback
    if (!window.requestIdleCallback) {
        window.requestIdleCallback = function(callback, options) {
            var timeout = options && options.timeout ? options.timeout : 0;
            var start = Date.now();
            return setTimeout(function() {
                callback({
                    didTimeout: false,
                    timeRemaining: function() {
                        return Math.max(0, 50 - (Date.now() - start));
                    }
                });
            }, 1);
        };
        
        window.cancelIdleCallback = function(id) {
            clearTimeout(id);
        };
    }

    // Batch DOM reads/writes to prevent forced reflows
    var readQueue = [];
    var writeQueue = [];
    var readScheduled = false;
    var writeScheduled = false;
    
    // Separate read and write phases to prevent forced reflows
    function scheduleReadFlush() {
        if (!readScheduled) {
            readScheduled = true;
            // Reads happen first, synchronously if possible
            requestAnimationFrame(function() {
                // Flush all reads first
                readQueue.forEach(function(fn) {
                    try {
                        fn();
                    } catch (e) {
                        console.warn('Batch read error:', e);
                    }
                });
                readQueue = [];
                readScheduled = false;
                
                // Then schedule writes
                scheduleWriteFlush();
            });
        }
    }
    
    function scheduleWriteFlush() {
        if (!writeScheduled) {
            writeScheduled = true;
            // Writes happen after reads
            requestAnimationFrame(function() {
                // Flush all writes
                writeQueue.forEach(function(fn) {
                    try {
                        fn();
                    } catch (e) {
                        console.warn('Batch write error:', e);
                    }
                });
                writeQueue = [];
                writeScheduled = false;
            });
        }
    }
    
    // Expose batch DOM operations
    window.batchDOM = {
        read: function(fn) {
            readQueue.push(fn);
            scheduleReadFlush();
        },
        write: function(fn) {
            writeQueue.push(fn);
            scheduleWriteFlush();
        },
        // Execute reads and writes in separate phases
        execute: function(readFn, writeFn) {
            if (readFn) {
                window.batchDOM.read(readFn);
            }
            if (writeFn) {
                window.batchDOM.write(writeFn);
            }
        }
    };
    
    // Cache layout properties to avoid repeated reads
    var layoutCache = new WeakMap();
    var cacheTimeout = 100; // Cache for 100ms
    
    function getCachedLayout(element, property, getter) {
        var cache = layoutCache.get(element);
        var now = Date.now();
        
        if (!cache) {
            cache = {};
            layoutCache.set(element, cache);
        }
        
        if (!cache[property] || (now - cache[property].time) > cacheTimeout) {
            cache[property] = {
                value: getter(),
                time: now
            };
        }
        
        return cache[property].value;
    }
    
    // Invalidate cache when DOM changes
    var cacheObserver = new MutationObserver(function() {
        // Clear cache on any DOM mutation
        layoutCache = new WeakMap();
    });
    
    if (document.body) {
        cacheObserver.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'class']
        });
    }
    
    // Expose layout caching utility
    window.cachedLayout = {
        get: function(element, property) {
            var getters = {
                'offsetWidth': function() { return element.offsetWidth; },
                'offsetHeight': function() { return element.offsetHeight; },
                'offsetTop': function() { return element.offsetTop; },
                'offsetLeft': function() { return element.offsetLeft; },
                'clientWidth': function() { return element.clientWidth; },
                'clientHeight': function() { return element.clientHeight; },
                'scrollWidth': function() { return element.scrollWidth; },
                'scrollHeight': function() { return element.scrollHeight; },
                'scrollTop': function() { return element.scrollTop; },
                'scrollLeft': function() { return element.scrollLeft; },
                'getBoundingClientRect': function() { return element.getBoundingClientRect(); }
            };
            
            var getter = getters[property];
            if (!getter) {
                throw new Error('Unknown layout property: ' + property);
            }
            
            return getCachedLayout(element, property, getter);
        },
        invalidate: function(element) {
            if (element) {
                layoutCache.delete(element);
            } else {
                layoutCache = new WeakMap();
            }
        }
    };
})();

