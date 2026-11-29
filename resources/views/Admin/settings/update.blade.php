@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">ویرایش تنظیمات: {{ $setting->title }}</h5>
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

    <form action="{{ route('settings.update', $setting->id) }}" method="POST" enctype="multipart/form-data" class="p-4">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">عنوان <span class="text-danger">*</span></label>
                <input type="text" name="title" maxlength="100"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $setting->title) }}" />
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">تلفن</label>
                <input type="text" name="phone" maxlength="20"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $setting->phone) }}" />
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">اینستاگرام</label>
                <input type="text" name="instagram" maxlength="100"
                       class="form-control @error('instagram') is-invalid @enderror"
                       value="{{ old('instagram', $setting->instagram) }}" placeholder="مثلاً @username" />
                @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">لوگو</label>
                @if($setting->logo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="{{ $setting->title }}"
                             width="80" height="80" style="object-fit: cover;" class="rounded" />
                    </div>
                @endif
                <input type="file" name="logo" accept="image/*"
                       class="form-control @error('logo') is-invalid @enderror" />
                <small class="text-muted">در صورت انتخاب نکردن، لوگوی قبلی حفظ می‌شود.</small>
                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label">توضیحات <span class="text-danger">*</span></label>
                <textarea name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $setting->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="{{ route('settings.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection