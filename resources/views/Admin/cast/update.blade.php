@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">ویرایش: {{ $cast->full_name }}</h5>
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

    <form action="{{ route('cast.update', $cast->id) }}" method="POST" enctype="multipart/form-data" class="p-4">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">نام کامل <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                       value="{{ old('full_name', $cast->full_name) }}" />
                @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">نقش <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror">
                    <option value="actor" {{ old('role', $cast->role) === 'actor' ? 'selected' : '' }}>بازیگر</option>
                    <option value="director" {{ old('role', $cast->role) === 'director' ? 'selected' : '' }}>کارگردان</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">تصویر</label>
                @if($cast->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $cast->image) }}" alt="{{ $cast->full_name }}"
                             width="80" height="80" style="object-fit: cover;" class="rounded-circle" />
                    </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="form-control @error('image') is-invalid @enderror" />
                <small class="text-muted">در صورت انتخاب نکردن، تصویر قبلی حفظ می‌شود.</small>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">توضیحات <span class="text-danger">*</span></label>
                <textarea name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $cast->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="{{ route('cast.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection