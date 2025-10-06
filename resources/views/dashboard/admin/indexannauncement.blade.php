@extends('layouts.adminHeader')
@section('content')
@include('sweetalert::alert')
{{-- <div class="modal fade" tabindex="-1" role="dialog" aria-hidden="false"> --}}
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Massage for Farmer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.annauncement') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class='form-group'>
                         <label for="title">Title</label>
                         <textarea cols="12" rows='2'  name="title" id="title" placeholder="Title" required class="form-control @error('title') is-invalid @enderror"  value="{{ old('title') }}" autocomplete="title"></textarea>
                         @error('title')
                         <span class="invalid-feedback" role="alert"> <strong>{{ $message . old('title') }}</strong> </span>
                     @enderror
                    </div>
                    <div class='form-group'>
                        <label for="description">Description</label>
                        <textarea cols="12" rows='6' type="text" name="description" id="description" placeholder="Message" class="form-control @error('message') is-invalid @enderror" required  value="{{ old('message') }}" autocomplete></textarea>
                        @error('message')
                        <span class="invalid-feedback" role="alert"> <strong>{{ $message . old('message') }}</strong></span>
                    @enderror

                    </div>
                    <div class='form-group'>
                        <label for="description">Image</label>
                        <input type="file" name="picture" class="form-control @error('image') is-invalid @enderror"  value="{{ old('image') }}" autocomplete>
                        @error('image')
                        <span class="invalid-feedback" role="alert"> <strong>{{ $message . old('image') }}</strong></span>
                    @enderror

                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Send Message</button>
                <button class="btn" data-dismiss="modal"><i class="flaticon-cancel-12"></i> Exit Hire!</button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection

