@extends('layouts.admin')

@section('template_title')
    Resource
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Learning Center') }}
                            </span>

                            <div class="float-right">
                                @if (Auth::user()->role_as == 1)
                                <a href="{{ route('resources.create') }}" class="btn btn-primary btn-sm float-right"
                                    data-placement="left">
                                    {{ __('Create New') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <!-- Carousel wrapper -->
                    <div id="carouselMultiItemExample" data-mdb-carousel-init
                        class="carousel slide carousel-dark text-center mt-3" data-mdb-ride="carousel">

                        <!-- Inner -->
                        <div class="carousel-inner py-4">
                            <!-- Single item -->
                            <div class="carousel-item active">
                                <div class="container">
                                    <div class="row">
                                        @foreach ($resources as $resource)
                                            <div class="col-lg-4">

                                                <div class="card mt-2">
                                                    <a href="{{ $resource->resource_url }}" target="_blank">
                                                    <img src="{{\App\Models\Resource::getImageByPath($resource->resource_thumbnail)}}" class="card-img-top"
                                                        width="300px" height="200px"  alt="Waterfall" />
                                                    </a>
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ $resource->resource }}</h5>
                                                        <p class="card-text">
                                                            {{ $resource->description }}
                                                        </p>
                                                        <div class="btn-group">

                                                            <a href="{{ $resource->resource_url }}" target="_blank"
                                                                class="btn btn-primary">View</a>
                                                            @if (Auth::user()->role_as == 1)
                                                            <a href="{{ route('resources.edit', $resource->id) }}"
                                                                class="btn btn-info">Edit</a>
                                                            <form action="{{ route('resources.destroy', $resource->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    {{ __('Delete') }}</button>
                                                            @endif
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <!-- Inner -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
