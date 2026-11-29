@php
    $canUpload = in_array($order->status, ['draft', 'quoted', 'confirmed'], true);
    $uploadErrors = $errors->getBag('artwork');
@endphp

<div class="x_panel">
    <div class="x_title"><h2>Artwork Files</h2><div class="clearfix"></div></div>
    <div class="x_content">

        @if($canUpload)
            <form action="{{ route('files.store', $order) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <input type="file" name="artwork" class="form-control" required
                               accept=".pdf,.png,.jpg,.jpeg,.tif,.tiff">
                        <small class="text-muted">
                            PDF, PNG, JPG or TIFF, up to 10 MB. Each upload is saved as a new version.
                        </small>
                        @if($uploadErrors->any())
                            <div class="text-danger" style="margin-top:6px;">{{ $uploadErrors->first() }}</div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary"><i class="fa fa-upload"></i> Upload</button>
                    </div>
                </div>
            </form>
            <hr>
        @endif

        @if($order->files->isEmpty())
            <p class="text-muted">No files uploaded yet.</p>
        @else
            <table class="table table-striped">
                <thead>
                    <tr><th>Version</th><th>File</th><th>Size</th><th>Uploaded by</th><th>Date</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($order->files as $f)
                        <tr>
                            <td>v{{ $f->version }}</td>
                            <td>{{ $f->original_name }}</td>
                            <td>{{ $f->humanSize() }}</td>
                            <td>{{ $f->uploader->name ?? '—' }}</td>
                            <td>{{ $f->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('files.download', $f) }}" class="btn btn-xs btn-info">
                                    <i class="fa fa-download"></i> Download
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>