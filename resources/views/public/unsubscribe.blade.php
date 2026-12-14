@extends('layouts.public_theme')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <form method="POST" action="{{ $actionUrl }}">
                @csrf
                <div class="card">
                    <div class="card bg-primary">
                        <div class="card-body text-center">
                            <img class="img-circle elevation-2" src="{{ config('settings.base_url') }}images/logo-mimi.png" alt="MC" style="width: 115px; height: 115px;">
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h2>Confirm Unsubscribe</h2>
                        <p>Please unsubscribe <strong>{{ $email }}</strong> from all MOMS Club Forum Lists?</p>
                        <button type="submit" class="btn bg-gradient-primary">Unsubscribe</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
