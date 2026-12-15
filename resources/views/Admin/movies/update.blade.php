@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">ویرایش فیلم: {{ $movie->title }}</h5>
        <a href="{{ route('movies.index') }}" class="btn btn-label-secondary">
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

    <form action="{{ route('movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf
        @method('PUT')

        @php
        $selectedCategory = (string) old('category_id', $movie->category_id);
        $selectedStatus = (string) old('status', (int) $movie->status);
        $selectedTags = old('tags', $movie->tags->pluck('id')->toArray());
        $selectedCollections = old('collections', $movie->collections->pluck('id')->toArray());
        $selectedGalleries = old('galleries', $movie->galleries->pluck('id')->toArray());
        $selectedCasts = old('castMembers', $movie->castMembers->pluck('id')->toArray());
        @endphp

        <div class="row g-4">
            <div class="col-12 col-md-6">
                <label for="title" class="form-label">عنوان <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $movie->title) }}"
                    placeholder="عنوان فیلم را وارد کنید" />
                @error('title') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="category_id" class="form-label">دسته بندی <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">— انتخاب —</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="year" class="form-label">سال <span class="text-danger">*</span></label>
                <input type="text" id="year" name="year" maxlength="4" dir="ltr"
                    class="form-control @error('year') is-invalid @enderror"
                    value="{{ old('year', $movie->year) }}"
                    placeholder="مثلاً 2024" />
                @error('year') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="country" class="form-label">کشور <span class="text-danger">*</span></label>
                <input type="text" id="country" name="country"
                    class="form-control @error('country') is-invalid @enderror"
                    value="{{ old('country', $movie->country) }}"
                    placeholder="کشور سازنده را وارد کنید" />
                @error('country') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="time" class="form-label">مدت زمان <span class="text-danger">*</span></label>
                <input type="text" id="time" name="time"
                    class="form-control @error('time') is-invalid @enderror"
                    value="{{ old('time', $movie->time) }}"
                    placeholder="مثلاً 120 دقیقه" />
                @error('time') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="imdb" class="form-label">IMDb</label>
                <input type="number" id="imdb" name="imdb" min="0" max="10" step="0.1" dir="ltr"
                    class="form-control @error('imdb') is-invalid @enderror"
                    value="{{ old('imdb', $movie->imdb) }}"
                    placeholder="عددی بین 0 تا 10" />
                @error('imdb') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="status" class="form-label">وضعیت <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="1" @selected($selectedStatus === '1')>فعال</option>
                    <option value="0" @selected($selectedStatus === '0')>غیرفعال</option>
                </select>
                @error('status') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="poster" class="form-label">پوستر</label>
                <input type="file" id="poster" name="poster" accept="image/*"
                    class="form-control @error('poster') is-invalid @enderror" />
                <div class="form-text">در صورت انتخاب نکردن، پوستر قبلی حفظ می‌شود.</div>
                @error('poster') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror

                @if($movie->poster)
                <div class="mt-3">
                    <div class="form-text mb-1">پوستر فعلی:</div>
                    <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}"
                        width="90" height="128" style="object-fit: cover;" class="rounded border" />
                </div>
                @endif
            </div>

            <div class="col-12 col-md-6">
                <label for="tags" class="form-label">تگ‌ها</label>
                <select id="tags" name="tags[]" multiple
                    class="form-select @error('tags') is-invalid @enderror"
                    style="height: 220px;">
                    @foreach($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags))>
                        {{ $tag->title }}
                    </option>
                    @endforeach
                </select>
                <div class="form-text">برای انتخاب چندگانه، Ctrl (ویندوز) یا Cmd (مک) را نگه دارید.</div>
                @error('tags') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="collections" class="form-label">کالکشن‌ها</label>
                <select id="collections" name="collections[]" multiple
                    class="form-select @error('collections') is-invalid @enderror"
                    style="height: 220px;">
                    @foreach($collections as $collection)
                    <option value="{{ $collection->id }}" @selected(in_array($collection->id, $selectedCollections))>
                        {{ $collection->title }}
                    </option>
                    @endforeach
                </select>
                <div class="form-text">برای انتخاب چندگانه، Ctrl (ویندوز) یا Cmd (مک) را نگه دارید.</div>
                @error('collections') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="galleries" class="form-label">گالری‌ها</label>
                <select id="galleries" name="galleries[]" multiple
                    class="form-select @error('galleries') is-invalid @enderror"
                    style="height: 220px;">
                    @foreach($galleries as $gallery)
                    <option value="{{ $gallery->id }}" @selected(in_array($gallery->id, $selectedGalleries))>
                        {{ $gallery->title }}
                    </option>
                    @endforeach
                </select>
                <div class="form-text">برای انتخاب چندگانه، Ctrl (ویندوز) یا Cmd (مک) را نگه دارید.</div>
                @error('galleries') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="castMembers" class="form-label">بازیگران و کارگردان‌ها</label>
                <select id="castMembers" name="castMembers[]" multiple
                    class="form-select @error('castMembers') is-invalid @enderror"
                    style="height: 220px;">
                    @foreach($castMembers as $cast)
                    <option value="{{ $cast->id }}" @selected(in_array($cast->id, $selectedCasts))>
                        {{ $cast->full_name }} ({{ $cast->role === 'actor' ? 'بازیگر' : 'کارگردان' }})
                    </option>
                    @endforeach
                </select>
                <div class="form-text">برای انتخاب چندگانه، Ctrl (ویندوز) یا Cmd (مک) را نگه دارید.</div>
                @error('castMembers') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label">توضیحات</label>
                <textarea id="description" name="description" rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="توضیح کوتاهی درباره فیلم بنویسید">{{ old('description', $movie->description) }}</textarea>
                @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="content" class="form-label">محتوا</label>
                <textarea id="content" name="content" rows="6"
                    class="form-control @error('content') is-invalid @enderror"
                    placeholder="متن کامل را وارد کنید">{{ old('content', $movie->content) }}</textarea>
                @error('content') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="{{ route('movies.index') }}" class="btn btn-label-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection