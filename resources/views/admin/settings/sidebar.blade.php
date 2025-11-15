<div class="col-xxl-3 col-lg-4 col-md-5">
    <div class="trk-card shadow">
        <div class="trk-card__body text-center">
            <h6>{{ auth()->user()->name }}</h6>
            <p>{{ auth()->user()->email }}</p>
            <div class="trk-card__body-content mt-4">
                <div class="trk-card__body-content mt-4">
                    <div class="custom-nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">

                        <button class="nav-link active mb-3" id="v-pills-general-settings-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-general-settings" type="button" role="tab"
                            aria-controls="v-pills-general-settings" aria-selected="true">

                            <i class="lni lni-cog"></i>
                            <span>{{ __('default.general_setting') }}</span>
                        </button>

                        <button class="nav-link mb-3" id="v-pillscol-md-10 col-lg-8 v-pills-company-info-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-company-info" type="button" role="tab"
                            aria-controls="v-pills-company-info" aria-selected="false"><i
                                class="lni lni-home"></i>
                            <span>{{ __('default.company_info') }}</span>
                        </button>

                        <button class="nav-link mb-3" id="v-pillscol-md-10 col-lg-8 v-pills-policy-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-policy" type="button" role="tab"
                            aria-controls="v-pills-policy" aria-selected="false"><i class="lni lni-protection"></i>
                            <span>{{ __('default.policy_setting') }}</span>
                        </button>

                        <button class="nav-link mb-3" id="v-pillscol-md-10 col-lg-8 v-pills-email_setting-tab"
                            data-bs-toggle="pill" data-bs-target="#v-pills-email_setting" type="button" role="tab"
                            aria-controls="v-pills-email_setting" aria-selected="false"><i class="lni lni-envelope"></i>
                            <span>{{ __('default.email_setting') }}</span>
                        </button>

                        @if (env('APP_DEBUG'))
                            <button class="nav-link mb-3" id="v-pillscol-md-10 col-lg-8 v-pills-developmemnt_tools-tab"
                                data-bs-toggle="pill" data-bs-target="#v-pills-developmemnt_tools" type="button"
                                role="tab" aria-controls="v-pills-developmemnt_tools" aria-selected="false"><i
                                    class="lni lni-code"></i>
                                <span>{{ __('default.dev_tools') }}</span>
                            </button>
                        @endif




                        <div id="sidebar-btn"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
