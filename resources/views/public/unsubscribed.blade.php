@extends('layouts.public_theme')

@section('content')
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                        <div class="col-md-12">
                            <div class="card">
                                <div class="card bg-primary">
                                    <div class="card-body text-center">
                                        <img class="img-circle elevation-2" src="{{ config('settings.base_url') }}images/logo-mimi.png" alt="MC" style="width: 115px; height: 115px;">
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="col-md-12"><br><br></div>
                                    <h2 class="text-center">Unsubscribed</h2>
                                    <p class="description text-center">You have successfully unsubscribed from all MOMS Club Forum Lists.<br>
                                    </p>

                                </div>
                            </div>
                        </div>
                        <!-- /.card -->
                    </div>
    <!-- /.col -->
    </div>

</div>
<!-- /.container- -->
@endsection
