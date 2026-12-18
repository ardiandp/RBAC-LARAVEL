
@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb', 'Dashboard')

@section('content')

<div class="row">

    <div class="col-lg-3 col-6">

        <div class="small-box text-bg-primary">

            <div class="inner">

                <h3>25</h3>

                <p>Total Users</p>

            </div>

            <div class="small-box-icon">
                <i class="bi bi-people"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box text-bg-success">

            <div class="inner">

                <h3>4</h3>

                <p>Total Roles</p>

            </div>

            <div class="small-box-icon">
                <i class="bi bi-shield-check"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box text-bg-warning">

            <div class="inner">

                <h3>18</h3>

                <p>Total Permissions</p>

            </div>

            <div class="small-box-icon">
                <i class="bi bi-key"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-3 col-6">

        <div class="small-box text-bg-danger">

            <div class="inner">

                <h3>8</h3>

                <p>Total Menus</p>

            </div>

            <div class="small-box-icon">
                <i class="bi bi-list"></i>
            </div>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            Welcome to IRNIS RBAC
        </h3>
    </div>

    <div class="card-body">

        <h5>
            Selamat datang, {{ auth()->user()->name }}!
        </h5>

        <p class="mb-0">
            Anda berhasil login ke aplikasi Laravel 13
            dengan theme AdminLTE 4.
        </p>

    </div>

</div>

@endsection
