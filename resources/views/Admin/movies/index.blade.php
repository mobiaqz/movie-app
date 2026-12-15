@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">فیلم‌ها</h5>
        <a href="{{ route('movies.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> افزودن فیلم
        </a>
    </div>

    @if (session('status'))
    <div class="alert alert-success alert-dismissible m-3" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>فیلم</th>
                    <th>دسته بندی</th>
                    <th>امتیاز</th>
                    <th>وضعیت</th>
                    <th>بازیگران/کارگردان‌ها</th>
                    <th>تگ‌ها</th>
                    <th>کالکشن‌ها</th>
                    <th>گالری</th>
                    <th class="text-center">عملیات</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($movies as $movie)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/' . ($movie->poster ?: 'movies/images.png')) }}"
                                alt="{{ $movie->poster ? $movie->title : 'بدون پوستر' }}"
                                width="50" height="70" style="object-fit: cover;" class="rounded border" />
                            <div>
                                <div class="fw-medium">{{ $movie->title }}</div>
                                <small class="text-muted">{{ $movie->year }} · {{ $movie->country }}</small>
                            </div>
                        </div>
                    </td>

                    <td>{{ $movie->category->name ?? '—' }}</td>

                    <td>
                        <div class="d-flex flex-column gap-1 align-items-start">
                            <span class="badge bg-label-warning">IMDb: {{ $movie->imdb }}</span>
                            @if($movie->ratings_count > 0)
                            <span class="badge bg-label-info">
                                ⭐ {{ number_format($movie->ratings_avg_rate, 1) }}
                                <span class="opacity-75">({{ $movie->ratings_count }} رأی)</span>
                            </span>
                            @endif
                        </div>
                    </td>

                    <td>
                        @if($movie->status)
                        <span class="badge bg-label-success">فعال</span>
                        @else
                        <span class="badge bg-label-danger">غیرفعال</span>
                        @endif
                    </td>

                    <td>
                        @forelse($movie->castMembers->take(3) as $cast)
                        <span class="badge bg-label-secondary me-1">{{ $cast->full_name }}</span>
                        @empty
                        <span class="text-muted">—</span>
                        @endforelse
                        @if($movie->castMembers->count() > 3)
                        <span class="badge bg-label-dark">+{{ $movie->castMembers->count() - 3 }}</span>
                        @endif
                    </td>

                    <td>
                        @forelse($movie->tags->take(3) as $tag)
                        <span class="badge bg-label-info me-1">{{ $tag->title }}</span>
                        @empty
                        <span class="text-muted">—</span>
                        @endforelse
                        @if($movie->tags->count() > 3)
                        <span class="badge bg-label-dark">+{{ $movie->tags->count() - 3 }}</span>
                        @endif
                    </td>

                    <td>
                        @forelse($movie->collections->take(3) as $collection)
                        <span class="badge bg-label-primary me-1">{{ $collection->title }}</span>
                        @empty
                        <span class="text-muted">—</span>
                        @endforelse
                        @if($movie->collections->count() > 3)
                        <span class="badge bg-label-dark">+{{ $movie->collections->count() - 3 }}</span>
                        @endif
                    </td>

                    <td>
                        @if($movie->galleries->count() > 0)
                        <span class="badge bg-label-warning">{{ $movie->galleries->count() }} تصویر</span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>

                    <td class="text-center">
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-label="عملیات">
                                <i class="ti ti-dots-vertical"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('movies.edit', $movie->id) }}">
                                    <i class="ti ti-pencil me-1"></i> ویرایش
                                </a>
                                <form action="{{ route('movies.destroy', $movie->id) }}" method="POST"
                                    onsubmit="return confirm('آیا از حذف فیلم مطمئن هستید؟')">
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
                    <td colspan="9" class="text-center text-muted py-5">هیچ فیلمی ثبت نشده است.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($movies->hasPages())
    <div class="card-footer d-flex justify-content-center">
        {{ $movies->links() }}
    </div>
    @endif
</div>
@endsection