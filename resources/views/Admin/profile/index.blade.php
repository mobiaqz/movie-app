@extends('Admin.layouts.master')

@section('content')
<!-- Content wrapper -->
<!-- Content -->
<h4 class="py-3 mb-4"><span class="text-muted fw-light">پروفایل کاربر /</span> پروفایل
</h4>
<!-- Header -->
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="user-profile-header-banner">
        <img src={{asset("admin/assets/img/pages/profile-banner.png")}} alt="Banner image" class="rounded-top" />
      </div>
      <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
        <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
          <img src={{asset("admin/assets/img/avatars/14.png")}} alt="user image"
            class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" />
        </div>
        <div class="flex-grow-1 mt-3 mt-sm-5">
          <div
            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
            <div class="user-profile-info">
              <h4>علی زمانی </h4>
              <ul
                class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                <li class="list-inline-item d-flex gap-1">
                  <i class="ti ti-color-swatch"></i> طراح UX
                </li>
                <li class="list-inline-item d-flex gap-1"><i class="ti ti-map-pin"></i> تهران</li>
                <li class="list-inline-item d-flex gap-1">
                  <i class="ti ti-calendar"></i> عضویت در فروردین 1400
                </li>
              </ul>
            </div>
            <a href="javascript:void(0)" class="btn btn-primary">
              <i class="ti ti-check me-1"></i>متصل شده
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--/ Header -->

<!-- Navbar pills -->
<div class="row">
  <div class="col-md-12">
    <ul class="nav nav-pills flex-column flex-sm-row mb-4">
      <li class="nav-item">
        <a class="nav-link active" href="javascript:void(0);"><i class="ti-xs ti ti-user-check me-1"></i>
          پروفایل </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="pages-profile-teams.html"><i class="ti-xs ti ti-users me-1"></i> تیم ها
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="pages-profile-projects.html"><i class="ti-xs ti ti-layout-grid me-1"></i>
          پروژه ها</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="pages-profile-connections.html"><i class="ti-xs ti ti-link me-1"></i>
          ارتباطات</a>
      </li>
    </ul>
  </div>
</div>
<!--/ Navbar pills -->

<!-- User Profile Content -->
<div class="row">
  <div class="col-xl-4 col-lg-5 col-md-5">
    <!-- About User -->
    <div class="card mb-4">
      <div class="card-body">
        <small class="card-text text-uppercase">درباره</small>
        <ul class="list-unstyled mb-4 mt-3">
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-user text-heading"></i><span class="fw-medium mx-2 text-heading">نام:</span>
            <span>علی زمانی</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-check text-heading"></i><span class="fw-medium mx-2 text-heading">وضعیت :</span>
            <span>فعال </span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-crown text-heading"></i><span class="fw-medium mx-2 text-heading">نقش:</span>
            <span>توسعه دهنده</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-flag text-heading"></i><span class="fw-medium mx-2 text-heading">کشور :</span>
            <span>ایران</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-file-description text-heading"></i><span
              class="fw-medium mx-2 text-heading">زبان:</span> <span>فارسی </span>
          </li>
        </ul>
        <small class="card-text text-uppercase">راه های ارتباطی</small>
        <ul class="list-unstyled mb-4 mt-3">
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-phone-call"></i><span class="fw-medium mx-2 text-heading">شماره تماس :</span>
            <span>(+91) 214425689</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-brand-skype"></i><span class="fw-medium mx-2 text-heading">اسکایپ :</span>
            <span>ali.z145</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-mail"></i><span class="fw-medium mx-2 text-heading">ایمیل:</span>
            <span>ali.za145@gmail.com</span>
          </li>
        </ul>
        <small class="card-text text-uppercase">تیم ها</small>
        <ul class="list-unstyled mb-0 mt-3">
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-brand-angular text-danger me-2"></i>
            <div class="d-flex flex-wrap">
              <span class="fw-medium me-2 text-heading">توسعه دهنده Backend
              </span><span>(126 عضو)</span>
            </div>
          </li>
          <li class="d-flex align-items-center">
            <i class="ti ti-brand-react-native text-info me-2"></i>
            <div class="d-flex flex-wrap">
              <span class="fw-medium me-2 text-heading">توسعه دهنده React</span><span>(98 عضو)</span>
            </div>
          </li>
        </ul>
      </div>
    </div>
    <!--/ About User -->
    <!-- Profile Overview -->
    <div class="card mb-4">
      <div class="card-body">
        <p class="card-text text-uppercase">نمای کلی</p>
        <ul class="list-unstyled mb-0">
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-check"></i><span class="fw-medium mx-2">تسک های کامپایل شده:</span>
            <span>13.5k</span>
          </li>
          <li class="d-flex align-items-center mb-3">
            <i class="ti ti-layout-grid"></i><span class="fw-medium mx-2">پروژه های کامپایل شده :</span>
            <span>146</span>
          </li>
          <li class="d-flex align-items-center">
            <i class="ti ti-users"></i><span class="fw-medium mx-2">ارتباطات:</span> <span>897</span>
          </li>
        </ul>
      </div>
    </div>
    <!--/ Profile Overview -->
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7">
    <!-- Activity Timeline -->
    <div class="card card-action mb-4">
      <div class="card-header align-items-center">
        <h5 class="card-action-title mb-0"> خط زمانی فعالیت</h5>
        <div class="card-action-element">
          <div class="dropdown">
            <button type="button" class="btn dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"
              aria-expanded="false">
              <i class="ti ti-dots-vertical text-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="javascript:void(0);">به اشتراک گذاری خط زمانی</a></li>
              <li><a class="dropdown-item" href="javascript:void(0);">پیشنهاد ویرایش</a></li>
              <li>
                <hr class="dropdown-divider" />
              </li>
              <li><a class="dropdown-item" href="javascript:void(0);">گزارش مشکل</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="card-body pb-0">
        <ul class="timeline ms-1 mb-0">
          <li class="timeline-item timeline-item-transparent">
            <span class="timeline-point timeline-point-primary"></span>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="mb-0">جلسه مشتری</h6>
                <small class="text-muted">امروز</small>
              </div>
              <p class="mb-2">جلسه پروژه با محمد @10:15 صبح</p>
              <div class="d-flex flex-wrap">
                <div class="avatar me-2">
                  <img src={{asset("admin/assets/img/avatars/3.png")}} alt="Avatar" class="rounded-circle" />
                </div>
                <div class="ms-1">
                  <h6 class="mb-0">هادی نمازی (مشتری)</h6>
                  <span>مدیر عامل Infibeam </span>
                </div>
              </div>
            </div>
          </li>
          <li class="timeline-item timeline-item-transparent">
            <span class="timeline-point timeline-point-success"></span>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="mb-0">یک پروژه جدید برای مشتری ایجاد کنید</h6>
                <small class="text-muted">2 روز پیش </small>
              </div>
              <p class="mb-0">فایل ها را به پوشه طراحی جدید اضافه کنید</p>
            </div>
          </li>
          <li class="timeline-item timeline-item-transparent">
            <span class="timeline-point timeline-point-danger"></span>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="mb-0">2 فایل پروژه جدید به اشتراک گذاشته شد</h6>
                <small class="text-muted">6 روز پیش</small>
              </div>
              <p class="mb-2">
                ارسال شده توسط مونا دیداری
                <img src={{asset("admin/assets/img/avatars/4.png")}} class="rounded-circle me-3" alt="avatar"
                  height="24" width="24" />
              </p>
              <div class="d-flex flex-wrap gap-2 pt-1">
                <a href="javascript:void(0)" class="me-3">
                  <img src={{asset("admin/assets/img/icons/misc/doc.png")}} alt="Document image" width="15"
                    class="me-2" />
                  <span class="fw-medium text-heading">دستورالعمل های برنامه</span>
                </a>
                <a href="javascript:void(0)">
                  <img src={{asset("admin/assets/img/icons/misc/xls.png")}} alt="Excel image" width="15"
                    class="me-2" />
                  <span class="fw-medium text-heading">نتایج تست</span>
                </a>
              </div>
            </div>
          </li>
          <li class="timeline-item timeline-item-transparent border-transparent">
            <span class="timeline-point timeline-point-info"></span>
            <div class="timeline-event">
              <div class="timeline-header">
                <h6 class="mb-0">وضعیت پروژه به روز شد</h6>
                <small class="text-muted">10 روز پیش</small>
              </div>
              <p class="mb-0">اپلیکیشن Woocommerce iOS تکمیل شد</p>
            </div>
          </li>
        </ul>
      </div>
    </div>
    <!--/ Activity Timeline -->
    <div class="row">
      <!-- Connections -->
      <div class="col-lg-12 col-xl-6">
        <div class="card card-action mb-4">
          <div class="card-header align-items-center">
            <h5 class="card-action-title mb-0">ارتباطات</h5>
            <div class="card-action-element">
              <div class="dropdown">
                <button type="button" class="btn dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <i class="ti ti-dots-vertical text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="javascript:void(0);">به اشتراک گذاری ارتباطات </a></li>
                  <li><a class="dropdown-item" href="javascript:void(0);">پیشنهاد ویرایش</a></li>
                  <li>
                    <hr class="dropdown-divider" />
                  </li>
                  <li><a class="dropdown-item" href="javascript:void(0);">گزارش مشکل</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="card-body">
            <ul class="list-unstyled mb-0">
              <li class="mb-3">
                <div class="d-flex align-items-start">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/avatars/2.png")}} alt="Avatar" class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">رضا راد</h6>
                      <small class="text-muted">45 ارتباط </small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <button class="btn btn-label-primary btn-icon btn-sm">
                      <i class="ti ti-user-check ti-xs"></i>
                    </button>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-start">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/avatars/3.png")}} alt="Avatar" class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">محمد توکلی</h6>
                      <small class="text-muted">1.32k ارتباط</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <button class="btn btn-primary btn-icon btn-sm">
                      <i class="ti ti-user-x ti-xs"></i>
                    </button>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-start">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/avatars/10.png")}} alt="Avatar" class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">نازنین مرادی</h6>
                      <small class="text-muted">125 ارتباط</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <button class="btn btn-primary btn-icon btn-sm">
                      <i class="ti ti-user-x ti-xs"></i>
                    </button>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-start">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/avatars/7.png")}} alt="Avatar" class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">دارا محرابی</h6>
                      <small class="text-muted">456 ارتباط</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <button class="btn btn-label-primary btn-icon btn-sm">
                      <i class="ti ti-user-check ti-xs"></i>
                    </button>
                  </div>
                </div>
              </li>

              <li class="mb-3">
                <div class="d-flex align-items-start">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/avatars/12.png")}} alt="Avatar" class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">ترانه بهروزی</h6>
                      <small class="text-muted">1.2k ارتباط</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <button class="btn btn-label-primary btn-icon btn-sm">
                      <i class="ti ti-user-check ti-xs"></i>
                    </button>
                  </div>
                </div>
              </li>
              <li class="text-center">
                <a href="javascript:;">مشاهده همه ارتباطات</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <!--/ Connections -->
      <!-- Teams -->
      <div class="col-lg-12 col-xl-6">
        <div class="card card-action mb-4">
          <div class="card-header align-items-center">
            <h5 class="card-action-title mb-0">تیم ها</h5>
            <div class="card-action-element">
              <div class="dropdown">
                <button type="button" class="btn dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <i class="ti ti-dots-vertical text-muted"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="javascript:void(0);">به اشتراک گذاری تیم ها</a></li>
                  <li><a class="dropdown-item" href="javascript:void(0);">پیشنهاد ویرایش</a></li>
                  <li>
                    <hr class="dropdown-divider" />
                  </li>
                  <li><a class="dropdown-item" href="javascript:void(0);">گزارش مشکل</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="card-body">
            <ul class="list-unstyled mb-0">
              <li class="mb-3">
                <div class="d-flex align-items-center">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/icons/brands/react-label.png")}} alt="Avatar"
                        class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">توسعه دهندگان React </h6>
                      <small class="text-muted">72 عضو</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <a href="javascript:;"><span class="badge bg-label-danger">توسعه دهنده</span></a>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-center">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/icons/brands/support-label.png")}} alt="Avatar"
                        class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">تیم پشتیبانی</h6>
                      <small class="text-muted">122 عضو </small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <a href="javascript:;"><span class="badge bg-label-primary">پشتیبانی</span></a>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-center">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/icons/brands/figma-label.png")}} alt="Avatar"
                        class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">طراحان UI </h6>
                      <small class="text-muted">7 عضو</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <a href="javascript:;"><span class="badge bg-label-info">طراح</span></a>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-center">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/icons/brands/vue-label.png")}} alt="Avatar"
                        class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">توسعه دهندگان Vue.js
                      </h6>
                      <small class="text-muted">289 عضو</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <a href="javascript:;"><span class="badge bg-label-danger">توسعه دهنده</span></a>
                  </div>
                </div>
              </li>
              <li class="mb-3">
                <div class="d-flex align-items-center">
                  <div class="d-flex align-items-start">
                    <div class="avatar me-2">
                      <img src={{asset("admin/assets/img/icons/brands/twitter-label.png")}} alt="Avatar"
                        class="rounded-circle" />
                    </div>
                    <div class="me-2 ms-1">
                      <h6 class="mb-0">دیجیتال مارکتینگ</h6>
                      <small class="text-muted">24 عضو</small>
                    </div>
                  </div>
                  <div class="ms-auto">
                    <a href="javascript:;"><span class="badge bg-label-secondary">مارکتینگ</span></a>
                  </div>
                </div>
              </li>
              <li class="text-center">
                <a href="javascript:;">مشاهده همه تیم ها</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <!--/ Teams -->
    </div>
    <!-- Projects table -->
    <div class="card mb-4">
      <div class="card-datatable table-responsive">
        <table class="datatables-projects table border-top">
          <thead>
            <tr>
              <th></th>
              <th></th>
              <th>نام</th>
              <th>لیدر</th>
              <th>تیم</th>
              <th class="w-px-200">وضعیت</th>
              <th>افدامات</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    <!--/ Projects table -->
  </div>
</div>
<!--/ User Profile Content -->
<!-- / Content -->
<div class="content-backdrop fade"></div>
<!-- Content wrapper -->
@endsection