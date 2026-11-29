@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">افزودن بازیگر/کارگردان جدید</h5>
        <a href="{{ route('cast.index') }}" class="btn btn-label-secondary">
            ← بازگشت به لیست
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger m-3">
            <strong>لطفاً خطاهای زیر را برطرف کنید:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cast.store') }}" method="POST" enctype="multipart/form-data" class="p-4">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">نام کامل <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                       value="{{ old('full_name') }}" />
                @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">نقش <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror">
                    <option value="actor" {{ old('role', 'actor') === 'actor' ? 'selected' : '' }}>بازیگر</option>
                    <option value="director" {{ old('role') === 'director' ? 'selected' : '' }}>کارگردان</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">تصویر</label>
                <input type="file" name="image" accept="image/*"
                       class="form-control @error('image') is-invalid @enderror" />
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">توضیحات <span class="text-danger">*</span></label>
                <textarea name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-primary">ذخیره</button>
            <a href="{{ route('cast.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection