@extends('adminlte.master')

@section('title')
    Edit Tanda Tangan Kepala Desa
@endsection

@section('content')
<div class="col-md-10 mx-auto">
<form role="form" action="{{route(('kepaladesaupdate'), $kepaladesa->id)}}" method="POST" enctype="multipart/form-data">
        <div class="card-body">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_ttd">Nama</label>
                <input type="text" name="nama_ttd" class="form-control {{$errors->first('nama_ttd') ? "is-invalid": ""}}" id="nama_ttd" value="{{$kepaladesa->nama_ttd}}">
                <div class="invalid-feedback">
                  {{$errors->first('nama_ttd')}}
                </div>
              </div>

                <div class="form-group">
                    <label for="exampleInputFile">Tanda Tangan Saat Ini</label> <br>
                    <img style="margin-top:9px; height: 70px; max-width: 220px; object-fit: contain; background: #fff; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 12px;" src="{{asset('storage/' . $kepaladesa->ttd)}}" alt="TTD {{$kepaladesa->nama_ttd}}">
                    <br> <br>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="ttd">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                    </div>
                  </div>
                <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('adminlte/plugins/summernote/summernote-bs4.min.css')}}">
@endpush

@push('script')
<script src="{{asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('adminlte/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<script src="{{asset('adminlte/plugins/summernote/summernote-bs4.min.js')}}"></script>
<script>
  $(function () {
    $('.textarea').summernote()
  })
</script>
<script type="text/javascript">
    $(document).ready(function () {
      bsCustomFileInput.init();
    });
    </script>
@endpush


