@extends('common.main')

@section('content')

<div class="container mt-4">
    <div class="row">

        <!-- Left Column: Login Form -->
        <div class="col-4">
            <div class="border p-3">
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Password:</label>
                    <input type="password" class="form-control">
                </div>
                <button class="btn btn-outline-dark"><i class="bi bi-android2"></i>Login</button>
                <a href="#">Forgot password?</a>
            </div>
        </div>

        <!-- Right Column: Pricing Content -->
        <div class="col-8">

            <h1 class="text-center">Pricing</h1>
            <p class="text-center">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>

            <!-- Image Placeholders -->
            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <img src="https://placehold.co/300x200" class="img-fluid">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <img src="https://placehold.co/300x200" class="img-fluid">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <img src="https://placehold.co/300x200" class="img-fluid">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <img src="https://placehold.co/300x200" class="img-fluid">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <img src="https://placehold.co/300x200" class="img-fluid">
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <img src="https://placehold.co/300x200" class="img-fluid">
                </div>
            </div>

            <!-- Compare Plans -->
            <h5 class="text-center">Compare Plans</h5>
            <table class="table text-center">
                <thead>
                    <tr>
                        <th></th>
                        <th>Free</th>
                        <th>Pro</th>
                        <th>Enterprise</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-start">Public</td>
                        <td>✓</td>
                        <td>✓</td>
                        <td>✓</td>
                    </tr>
                    <tr>
                        <td class="text-start">Private</td>
                        <td>✓</td>
                        <td>✓</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="text-start">Permissions</td>
                        <td>✓</td>
                        <td></td>
                        <td>✓</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection