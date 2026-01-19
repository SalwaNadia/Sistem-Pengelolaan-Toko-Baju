@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    {{-- Table Slideshow --}}
    <div class="row">
        <div class="col">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">Slideshow</h4>
                </div>

                <div class="card-body">

                    {{-- Alert Error --}}
                    @if ($message = Session::get('error'))
                        <div class="alert alert-warning">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    {{-- Alert Success --}}
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="50px">No</th>
                                    <th>Gambar</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($itemslideshow as $slide)
                                    <tr>
                                        <td>{{ ++$no }}</td>

                                        <td>
                                            @if ($slide->foto != null)
                                                <img 
                                                    src="{{ Storage::url($slide->foto) }}" 
                                                    alt="{{ $slide->caption_title }}"
                                                    width="150px"
                                                    class="img-thumbnail"
                                                >
                                            @endif
                                        </td>

                                        <td>{{ $slide->caption_title }}</td>

                                        <td>{{ $slide->caption_content }}</td>

                                        <td>
                                            <form 
                                                action="{{ route('slideshow.destroy', $slide->id) }}" 
                                                method="POST" 
                                                style="display:inline;"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger mb-2">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{ $itemslideshow->links() }}
                    </div>
                </div>

                {{-- Form Upload --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">

                            <form 
                                action="{{ url('/admin/slideshow') }}" 
                                method="POST" 
                                enctype="multipart/form-data"
                            >
                                @csrf

                                <div class="form-group">
                                    <label for="image">Foto</label><br>
                                    <input type="file" name="image" id="image">
                                </div>

                                <div class="form-group">
                                    <label for="caption_title">Title</label>
                                    <input 
                                        type="text" 
                                        name="caption_title" 
                                        id="caption_title" 
                                        class="form-control"
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="caption_content">Content</label>
                                    <textarea 
                                        name="caption_content" 
                                        id="caption_content" 
                                        rows="3" 
                                        class="form-control"
                                    ></textarea>
                                </div>

                                <div class="form-group">
                                    <button class="btn btn-primary">Upload</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection