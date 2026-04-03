@extends('layouts.app')

@section('title', 'KiplePay Test Information')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>KiplePay Test Information
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5 class="alert-heading">Testing Environment</h5>
                        <p class="mb-0">
                            The following information is for testing purposes only. 
                            Use these credentials to test the payment integration in the UAT environment.
                        </p>
                    </div>

                    <div class="row">
                        <!-- Test Credit Cards -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-credit-card me-2"></i>Test Credit Cards
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Card Type</th>
                                                    <th>Card Number</th>
                                                    <th>Expiry</th>
                                                    <th>CVV</th>
                                                    <th>3D Secure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><span class="badge bg-primary">Visa</span></td>
                                                    <td><code>4508750015741019</code></td>
                                                    <td>01/39</td>
                                                    <td>123</td>
                                                    <td><span class="badge bg-success">Yes</span></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="badge bg-warning">Mastercard</span></td>
                                                    <td><code>5123450000000008</code></td>
                                                    <td>01/39</td>
                                                    <td>123</td>
                                                    <td><span class="badge bg-success">Yes</span></td>
                                                </tr>
                                                <tr>
                                                    <td><span class="badge bg-primary">Visa 3DS</span></td>
                                                    <td><code>2223000000000007</code></td>
                                                    <td>01/39</td>
                                                    <td>123</td>
                                                    <td><span class="badge bg-success">Yes</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Accounts -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user me-2"></i>Test Accounts
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <h6>Merchant Test Account</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>Merchant ID:</strong></td>
                                                <td><code>{{ $testAccounts['merchant_id'] }}</code></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Merchant Secret:</strong></td>
                                                <td><code>{{ $testAccounts['merchant_secret'] }}</code></td>
                                            </tr>
                                        </table>
                                    </div>
                                    
                                    <div>
                                        <h6>KiplePay Member Test Account</h6>
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>Member ID:</strong></td>
                                                <td><code>{{ $testAccounts['member_id'] }}</code></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Password:</strong></td>
                                                <td><code>{{ $testAccounts['member_password'] }}</code></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-list me-2"></i>Available Payment Methods
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <h6>Credit Card</h6>
                                            <ul class="list-unstyled">
                                                <li><code>CC</code> - Credit Card</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-4">
                                            <h6>Internet Banking (FPX)</h6>
                                            <ul class="list-unstyled">
                                                <li><code>CIMB</code> - CIMB Clicks</li>
                                                <li><code>MYBB</code> - Maybank2u</li>
                                                <li><code>MYBB2E</code> - Maybank2e</li>
                                                <li><code>RHBB</code> - RHB Now</li>
                                                <li><code>HLBB</code> - Hong Leong Bank</li>
                                                <li><code>PUBB</code> - Public Bank</li>
                                                <li><code>AMBB</code> - AmBank</li>
                                                <li><code>BIBB</code> - Bank Islam</li>
                                                <li><code>AFBB</code> - Affin Bank</li>
                                                <li><code>ALBB</code> - Alliance Bank</li>
                                                <li><code>AGRB</code> - Agrobank</li>
                                                <li><code>BSNB</code> - Bank Simpanan Nasional</li>
                                                <li><code>BMMB</code> - Bank Muamalat</li>
                                                <li><code>BKRB</code> - Bank Kerjasama Rakyat</li>
                                                <li><code>HSBC</code> - HSBC Bank</li>
                                                <li><code>OCBC</code> - OCBC Bank</li>
                                                <li><code>SCBB</code> - Standard Chartered</li>
                                                <li><code>UOBB</code> - United Overseas Bank</li>
                                                <li><code>KFHB</code> - Kuwait Finance House</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-4">
                                            <h6>E-Wallets & Others</h6>
                                            <ul class="list-unstyled">
                                                <li><code>WEBCASH</code> - KiplePay Wallet</li>
                                                <li><code>BOOST</code> - Boost</li>
                                                <li><code>TNG</code> - TouchNGo</li>
                                                <li><code>GRABPAY</code> - GrabPay</li>
                                                <li><code>MAE</code> - MAE eWallet</li>
                                                <li><code>SHOPEEPAY</code> - ShopeePay</li>
                                                <li><code>WECHAT</code> - WeChat Pay</li>
                                                <li><code>ALIPAY</code> - Alipay</li>
                                                <li><code>GPAY</code> - Google Pay</li>
                                                <li><code>DNQR</code> - DuitNow QR</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testing Instructions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0">
                                        <i class="fas fa-flask me-2"></i>Testing Instructions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <ol>
                                        <li><strong>Credit Card Testing:</strong>
                                            <ul>
                                                <li>Use any of the test credit card numbers provided above</li>
                                                <li>Use expiry date: 01/39</li>
                                                <li>Use CVV: 123</li>
                                                <li>All test cards are enrolled for 3D Secure</li>
                                            </ul>
                                        </li>
                                        <li><strong>FPX Testing:</strong>
                                            <ul>
                                                <li>Select any bank from the FPX options</li>
                                                <li>You will be redirected to a simulator page</li>
                                                <li>Complete the payment simulation</li>
                                            </ul>
                                        </li>
                                        <li><strong>KiplePay Wallet Testing:</strong>
                                            <ul>
                                                <li>Use Member ID: {{ $testAccounts['member_id'] }}</li>
                                                <li>Use Password: {{ $testAccounts['member_password'] }}</li>
                                                <li>Complete the wallet payment process</li>
                                            </ul>
                                        </li>
                                        <li><strong>Return Codes:</strong>
                                            <ul>
                                                <li><code>100</code> - Success</li>
                                                <li><code>E1</code> - Failed</li>
                                                <li><code>E2</code> - Aborted</li>
                                                <li><code>-1</code> - Validation Error</li>
                                            </ul>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('donate-now') }}" class="btn btn-primary">
                            <i class="fas fa-credit-card me-2"></i>Test Payment
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
