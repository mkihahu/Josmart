@extends('theme.backend.master')
@section('title', 'Settings - Josmart Technologies')
@section('content')
<div class="content">
    <!-- Start Content-->
    <div class="container-xxl">
        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Website Settings</h4>
            </div>

            <div class="text-end">
                <ol class="breadcrumb m-0 py-0">
                    <li class="breadcrumb-item"><i class="mdi mdi-home-circle align-middle"></i><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Website Settings</li>
                </ol>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item">
                    <a class="nav-link active" href="javascript:void(0);"><i class="bx bx-user me-1"></i> Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages-account-settings-security.html"
                    ><i class="bx bx-lock-alt me-1"></i> Security</a
                    >
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages-account-settings-billing.html"
                    ><i class="bx bx-detail me-1"></i> Billing & Plans</a
                    >
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages-account-settings-notifications.html"
                    ><i class="bx bx-bell me-1"></i> Notifications</a
                    >
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages-account-settings-connections.html"
                    ><i class="bx bx-link-alt me-1"></i> Connections</a
                    >
                </li>
                </ul>
                <div class="card mb-4">
                <h5 class="card-header">Website Details</h5>
                <!-- Account -->
                {{-- <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-4">
                        <img
                            src="{{asset('backend/assets/images/logo-dark.png')}}"
                            alt="user-avatar"
                            class="d-block rounded"
                            height="100"
                            width="100"
                            id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                            <span class="d-none d-sm-block">Upload New Logo</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input
                                type="file"
                                id="upload"
                                class="account-file-input"
                                hidden
                                accept="image/png, image/jpeg" />
                            </label>
                            <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                            <i class="bx bx-reset d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Reset</span>
                            </button>

                            <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                        </div>
                        <img
                            src="{{asset('backend/assets/images/logo-sm.png')}}"
                            alt="user-avatar"
                            class="d-block rounded"
                            height="100"
                            width="100"
                            id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                            <span class="d-none d-sm-block">Upload New Icon</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input
                                type="file"
                                id="upload"
                                class="account-file-input"
                                hidden
                                accept="image/png, image/jpeg" />
                            </label>
                            <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                            <i class="bx bx-reset d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Reset</span>
                            </button>

                            <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                        </div>
                        <img
                            src="{{asset('backend/assets/images/favicon.png')}}"
                            alt="user-avatar"
                            class="d-block rounded"
                            height="100"
                            width="100"
                            id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                            <span class="d-none d-sm-block">Upload New Favicon</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input
                                type="file"
                                id="upload"
                                class="account-file-input"
                                hidden
                                accept="image/png, image/jpeg" />
                            </label>
                            <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                            <i class="bx bx-reset d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Reset</span>
                            </button>

                            <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                        </div>
                    </div>
                </div> --}}
                <hr class="my-0" />
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label>Website Name</label>
                                <input type="text" name="website_name" value="{{ $settings->website_name }}" class="form-control" placeholder="Enter Website Name">
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="website_url" class="form-label">Website URL</label>
                                <input class="form-control" type="text" name="website_url" id="website_url" value="{{ $settings->website_url }}" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="website_email" class="form-label">Contact E-mail</label>
                                <input class="form-control" type="email" id="website_email" name="website_email" value="{{ $settings->website_email }}"
                                    placeholder="Enter contact email address" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="website_email" class="form-label">Support E-mail</label>
                                <input class="form-control" type="email" id="support_email" name="support_email" value="{{ $settings->support_email }}"
                                    placeholder="Enter contact email address" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="website_phone" class="form-label">Contact Phone</label>
                                <input class="form-control" type="text" id="website_phone" name="website_phone" value="{{ $settings->website_phone }}"
                                    placeholder="Enter support phone number" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="support_phone" class="form-label">Support Phone</label>
                                <input class="form-control" type="text" id="support_phone" name="support_phone" value="{{ $settings->support_phone }}"
                                    placeholder="Enter contact phone number" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="address_line1" class="form-label">Address Line 1</label>
                                <input class="form-control" type="text" id="address_line1" name="address_line1" value="{{ $settings->address_line1 }}"
                                    placeholder="Enter street address" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="address_line2" class="form-label">Address Line 2</label>
                                <input class="form-control" type="text" id="address_line2" name="address_line2" value="{{ $settings->address_line2 }}"
                                    placeholder="Enter building/office number" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="country" class="form-label">Country</label>
                                <input class="form-control" type="text" id="country" name="country" value="{{ $settings->country }}"
                                    placeholder="Enter Country" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="region" class="form-label">Region</label>
                                <input class="form-control" type="text" id="region" name="region" value="{{ $settings->region }}"
                                    placeholder="Enter Region" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input class="form-control" type="text" id="city" name="city" value="{{ $settings->city }}"
                                    placeholder="Enter City" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input class="form-control" type="text" id="postal_code" name="postal_code" value="{{ $settings->postal_code }}"
                                    placeholder="Enter Postal Code" />
                            </div>
                            <div class="mb-3 col-md-3">
                                <label for="facebook" class="form-label">Facebook</label>
                                <input class="form-control" type="text" id="facebook" name="facebook" value="{{ $settings->facebook }}"
                                    placeholder="Facebook Link" />
                            </div>
                            <div class="mb-3 col-md-3">
                                <label for="twitter" class="form-label">Twitter</label>
                                <input class="form-control" type="text" id="twitter" name="twitter" value="{{ $settings->twitter }}"
                                    placeholder="Twitter Link" />
                            </div>
                            <div class="mb-3 col-md-3">
                                <label for="instagram" class="form-label">Intagram</label>
                                <input class="form-control" type="text" id="instagram" name="instagram" value="{{ $settings->instagram }}"
                                    placeholder="Intagram Link" />
                            </div>
                            <div class="mb-3 col-md-3">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <input class="form-control" type="text" id="whatsapp" name="whatsapp" value="{{ $settings->whatsapp }}"
                                    placeholder="WhatsApp Number" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="slogan" class="form-label">Company Slogan</label>
                                <input class="form-control" type="text" id="slogan" name="slogan" value="{{ $settings->slogan }}"
                                    placeholder="Enter Company Slogan" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="copyright" class="form-label">Footer Text</label>
                                <input class="form-control" type="text" id="copyright" name="copyright" value="{{ $settings->copyright }}"
                                    placeholder="Enter Footer Text" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="meta_title" class="form-label">Meta Title</label>
                                <input class="form-control" type="text" id="meta_title" name="meta_title" value="{{ $settings->meta_title }}"
                                    placeholder="Enter Meta Title" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <input class="form-control" type="text" id="meta_keywords" name="meta_keywords" value="{{ $settings->meta_keywords }}"
                                    placeholder="Enter Meta Keywords separated by commas." />
                            </div>
                            <div class="mb-3 col-md-12">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" rows="3" placeholder="Enter Meta Description">{{ $settings->meta_description }}</textarea>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                                <img
                                    src="{{asset('backend/assets/images/logo-dark.png')}}"
                                    alt="user-avatar"
                                    class="d-block rounded"
                                    height="100"
                                    width="100"
                                    id="uploadedAvatar" />
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                    <span class="d-none d-sm-block">Upload New Logo</span>
                                    <i class="bx bx-upload d-block d-sm-none"></i>
                                    <input
                                        type="file"
                                        id="upload"
                                        class="account-file-input"
                                        name="website_logo"
                                        hidden
                                        accept="image/png, image/jpeg" />
                                    </label>
                                    <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                                    <i class="bx bx-reset d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                    </button>

                                    <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                                </div>
                                <img
                                    src="{{asset('backend/assets/images/logo-sm.png')}}"
                                    alt="user-avatar"
                                    class="d-block rounded"
                                    height="100"
                                    width="100"
                                    id="uploadedAvatar" />
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                    <span class="d-none d-sm-block">Upload New Icon</span>
                                    <i class="bx bx-upload d-block d-sm-none"></i>
                                    <input
                                        type="file"
                                        id="upload"
                                        class="account-file-input"
                                        name="website_icon"
                                        hidden
                                        accept="image/png, image/jpeg" />
                                    </label>
                                    <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                                    <i class="bx bx-reset d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                    </button>

                                    <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                                </div>
                                <img
                                    src="{{asset('backend/assets/images/favicon.png')}}"
                                    alt="user-avatar"
                                    class="d-block rounded"
                                    height="100"
                                    width="100"
                                    id="uploadedAvatar" />
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                                    <span class="d-none d-sm-block">Upload New Favicon</span>
                                    <i class="bx bx-upload d-block d-sm-none"></i>
                                    <input
                                        type="file"
                                        id="upload"
                                        class="account-file-input"
                                        name="favicon"
                                        hidden
                                        accept="image/png, image/jpeg" />
                                    </label>
                                    <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                                    <i class="bx bx-reset d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                    </button>

                                    <p class="mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                            <button type="reset" class="btn btn-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
                <!-- /Account -->
                </div>
                <div class="card">
                <h5 class="card-header">Delete Account</h5>
                <div class="card-body">
                    <div class="mb-3 col-12 mb-0">
                    <div class="alert alert-warning">
                        <h6 class="alert-heading mb-1">Are you sure you want to delete your account?</h6>
                        <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                    </div>
                    </div>
                    <form id="formAccountDeactivation" onsubmit="return false">
                    <div class="form-check mb-3">
                        <input
                        class="form-check-input"
                        type="checkbox"
                        name="accountActivation"
                        id="accountActivation" />
                        <label class="form-check-label" for="accountActivation"
                        >I confirm my account deactivation</label
                        >
                    </div>
                    <button type="submit" class="btn btn-danger deactivate-account">Deactivate Account</button>
                    </form>
                </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-xxl -->
</div> <!-- content -->
@endsection
