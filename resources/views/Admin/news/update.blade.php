@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">ویرایش خبر: {{ $news->title }}</h5>
        <a href="{{ route('news.index') }}" class="btn btn-label-secondary">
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

    <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf
        @method('PUT')

        @php
        $selectedCategory = (string) old('category_id', $news->category_id);
        $selectedStatus = (string) old('status', (int) $news->status);
        @endphp

        <div class="row g-4">
            <div class="col-12 col-md-8">
                <label for="title" class="form-label">عنوان <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $news->title) }}"
                    placeholder="عنوان خبر را وارد کنید" />
                @error('title') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-4">
                <label for="category_id" class="form-label">دسته‌بندی <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">— انتخاب —</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategory === (string) $category->id)>
                        {{ $category->title }}
                    </option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-8">
                <label for="image" class="form-label">تصویر</label>
                <input type="file" id="image" name="image" accept="image/*"
                    class="form-control @error('image') is-invalid @enderror" />
                <div class="form-text">در صورت انتخاب نکردن، تصویر قبلی حفظ می‌شود.</div>
                @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                @if($news->image)
                <div class="mt-3">
                    <div class="form-text mb-1">تصویر فعلی:</div>
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}"
                        width="160" height="100" style="object-fit: cover;" class="rounded border" />
                </div>
                @endif
            </div>

            <div class="col-12 col-md-4">
                <label for="status" class="form-label">وضعیت <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="1" @selected($selectedStatus === '1')>فعال</option>
                    <option value="0" @selected($selectedStatus === '0')>غیرفعال</option>
                </select>
                @error('status') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label">توضیحات <span class="text-danger">*</span></label>
                <textarea id="description" name="description" rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="توضیح کوتاهی درباره خبر بنویسید">{{ old('description', $news->description) }}</textarea>
                @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="content" class="form-label">محتوا <span class="text-danger">*</span></label>
                <textarea id="content" name="content" rows="8"
                    class="form-control @error('content') is-invalid @enderror"
                    placeholder="متن کامل خبر را وارد کنید">{{ old('content', $news->content) }}</textarea>
                @error('content') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="{{ route('news.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection