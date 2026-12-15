@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">ویرایش تصویر: {{ $gallery->title }}</h5>
        <a href="{{ route('gallery.index') }}" class="btn btn-label-secondary">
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

    <form action="{{ route('gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf
        @method('PUT')

        @php
        $selectedMovies = old('movies', $gallery->movies->pluck('id')->toArray());
        $selectedStatus = (string) old('status', (int) $gallery->status);
        @endphp

        <div class="row g-4">
            <div class="col-12 col-md-6">
                <label for="title" class="form-label">عنوان <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $gallery->title) }}"
                    placeholder="عنوان تصویر را وارد کنید" />
                @error('title') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="status" class="form-label">وضعیت <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="1" @selected($selectedStatus === '1')>فعال</option>
                    <option value="0" @selected($selectedStatus === '0')>غیرفعال</option>
                </select>
                @error('status') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="image" class="form-label">تصویر</label>
                <input type="file" id="image" name="image" accept="image/*"
                    class="form-control @error('image') is-invalid @enderror" />
                <div class="form-text">در صورت انتخاب نکردن، تصویر قبلی حفظ می‌شود.</div>
                @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                @if($gallery->image)
                <div class="mt-3">
                    <div class="form-text mb-1">تصویر فعلی:</div>
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}"
                        width="160" height="100" style="object-fit: cover;" class="rounded border" />
                </div>
                @endif
            </div>

            <div class="col-12">
                <label for="movies" class="form-label">فیلم‌ها</label>
                <select id="movies" name="movies[]" multiple
                    class="form-select @error('movies') is-invalid @enderror"
                    style="height: 220px;">
                    @foreach($movies as $movie)
                    <option value="{{ $movie->id }}" @selected(in_array($movie->id, $selectedMovies))>
                        {{ $movie->title }}
                    </option>
                    @endforeach
                </select>
                <div class="form-text">برای انتخاب چندگانه، Ctrl (ویندوز) یا Cmd (مک) را نگه دارید.</div>
                @error('movies') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="{{ route('gallery.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection