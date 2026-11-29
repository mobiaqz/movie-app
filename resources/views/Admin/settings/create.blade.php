@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">افزودن تنظیمات جدید</h5>
        <a href="{{ route('settings.index') }}" class="btn btn-label-secondary">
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

    <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data" class="p-4">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">عنوان <span class="text-danger">*</span></label>
                <input type="text" name="title" maxlength="100"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" />
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">تلفن</label>
                <input type="text" name="phone" maxlength="20"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}" />
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">اینستاگرام</label>
                <input type="text" name="instagram" maxlength="100"
                       class="form-control @error('instagram') is-invalid @enderror"
                       value="{{ old('instagram') }}" placeholder="مثلاً @username" />
                @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">لوگو</label>
                <input type="file" name="logo" accept="image/*"
                       class="form-control @error('logo') is-invalid @enderror" />
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
            <a href="{{ route('settings.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection