@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">تنظیمات سایت</h5>
        <a href="{{ route('settings.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> افزودن تنظیمات
        </a>
    </div>

    @if (session('status'))
    <div class="alert alert-success m-3">{{ session('status') }}</div>
    @endif

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>لوگو</th>
                    <th>عنوان</th>
                    <th>توضیحات</th>
                    <th>تلفن</th>
                    <th>اینستاگرام</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($settings as $item)
                <tr>
                    <td>
                        @if($item->logo)
                        <img src="{{ asset('storage/' . $item->logo) }}"
                            alt="{{ $item->title }}"
                            style="max-width: 70px; max-height: 50px; object-fit: contain;" />
                        @else
                        <img src="{{ asset('storage/settings/images.png') }}"
                            alt="بدون لوگو"
                            style="max-width: 70px; max-height: 50px; object-fit: contain;" />
                        @endif
                    </td>
                    <td><span class="fw-medium">{{ $item->title }}</span></td>
                    <td>{{ \Illuminate\Support\Str::limit($item->description, 60) }}</td>
                    <td>{{ $item->phone ?? '—' }}</td>
                    <td>{{ $item->instagram ?? '—' }}</td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('settings.edit', $item->id) }}">
                                    <i class="ti ti-pencil me-1"></i> ویرایش
                                </a>
                                <form action="{{ route('settings.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('آیا از حذف این تنظیمات مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="ti ti-trash me-1"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">هیچ تنظیماتی ثبت نشده است.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3">
        {{ $settings->links() }}
    </div>
</div>
@endsection