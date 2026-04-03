import re
import os

def minify_css(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Remove comments
    content = re.sub(r'/\*[\s\S]*?\*/', '', content)
    # Remove whitespace
    content = re.sub(r'\s+', ' ', content)
    content = re.sub(r'\s?([{:;}])\s?', r'\1', content)
    content = content.replace(';}', '}')
    
    return content

base_path = r'c:\Users\osama\OneDrive\Documents\Codes\Webhaus Digital\ysr-v2\Foundation\public\assets\css'
files_to_minify = ['style.css', 'responsive.css']

for filename in files_to_minify:
    full_path = os.path.join(base_path, filename)
    if os.path.exists(full_path):
        minified = minify_css(full_path)
        new_filename = filename.replace('.css', '.min.css')
        new_path = os.path.join(base_path, new_filename)
        with open(new_path, 'w', encoding='utf-8') as f:
            f.write(minified)
        print(f"Minified {filename}: {os.path.getsize(full_path)} -> {os.path.getsize(new_path)} bytes")
    else:
        print(f"File not found: {full_path}")
