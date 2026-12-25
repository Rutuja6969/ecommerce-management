<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h2>Edit Variant</h2>
    <a href="{{ route('admin.variants.index') }}">Back</a>

    @foreach($errors->all() as $error)
        <div class="alert alert-danger">{{ $error }}</div>
    @endforeach

    <form action="{{ route('admin.variants.update', $variant) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.variants.form')
    </form>
</div>