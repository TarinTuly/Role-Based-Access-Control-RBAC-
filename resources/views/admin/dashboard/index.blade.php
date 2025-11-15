@extends('admin.layouts.master')

@section('title')
    Admin Dashboard
@endsection

@section('container')

<div class="admin">
    <div class="row g-4">

        <div class="col-lg-8">
            <div class="trk-card height-100">
                <div class="trk-card__header">
                    <div>
                        <h5>Traffic Analytics</h5>
                        <p >Tracking traffic analytics</p>
                    </div>
                </div>
                <div class="trk-card__body">
                    <div id="mixChart1">
                    </div>
                </div>
            </div>
        </div>



        <div class="col-lg-4">
            <div class="trk-card height-100">
                <div class="trk-card__header d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h6>Todo</h6>
                        <p class="mb-0">All todo items</p>
                    </div>
                    <div>
                        <a  href="#" class="btn btn-primary">Add New</a>
                    </div>
                </div>
                <div class="trk-card__body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>

                        <div class="flex-grow-1">
                            <a href="#" class="fw-semibold fs-6">Stakeholder Meeting</a>
                            <span class="text-muted fw-medium d-block">Due in 2 Days</span>
                        </div>

                        <span class="badge badge-primary fs-8 fw-bold">New</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>

                        <div class="flex-grow-1">
                            <a href="#" class="fw-semibold fs-6">Create FireStone Logo</a>
                            <span class="text-muted fw-medium d-block">Due in 2 Days</span>
                        </div>

                        <span class="badge badge-success fs-8 fw-bold">New</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>

                        <div class="flex-grow-1">
                            <a href="#" class="fw-semibold fs-6">Customers Update</a>
                            <span class="text-muted fw-medium d-block">Due in 12 Days</span>
                        </div>

                        <span class="badge badge-warning fs-8 fw-bold">New</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>

                        <div class="flex-grow-1">
                            <a href="#" class="fw-semibold fs-6">Project Meeting</a>
                            <span class="text-muted fw-medium d-block">Due in 3 Days</span>
                        </div>

                        <span class="badge badge-danger fs-8 fw-bold">New</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>

                        <div class="flex-grow-1">
                            <a href="#" class="fw-semibold fs-6">Create FireStone Logo</a>
                            <span class="text-muted fw-medium d-block">Due in 2 Days</span>
                        </div>

                        <span class="badge badge-success fs-8 fw-bold">New</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="form-check form-check-solid me-3">
                            <input class="form-check-input" type="checkbox" value="">
                        </div>

                        <div class="flex-grow-1">
                            <a href="#" class="fw-semibold fs-6">Customers Update</a>
                            <span class="text-muted fw-medium d-block">Due in 12 Days</span>
                        </div>

                        <span class="badge badge-warning fs-8 fw-bold">New</span>
                    </div>
                </div>
            </div>
        </div>

                <div class="col-lg-4">
            <div class="trk-card height-100">

                <div class="trk-card__header">
                    <div>
                        <h5>{{ __('default.recent_activities') }}</h5>
                        <p>{{ count($data['activities']) > 10 ? 10 : count($data['activities']) }}
                            activities out of
                            {{ Spatie\Activitylog\Models\Activity::where('causer_id', '!=', null)->count() }}
                        </p>
                    </div>
                </div>


                <div class="trk-card__body">
                    <ul class="list-group list-group-flush">
                    @foreach ($data['activities'] as $activity)
                        {{-- Label --}}
                            {{-- Badge --}}
                            <li class="list-group-item bg-transparent border-0">
                                {{ $activity['updated_at'] }}
                                <i class="lni lni-opera {{ $activity['class'] }} icon-xxl"  aria-hidden="true"></i>
                                {!! $activity['details'] !!}
                                @if ($activity['link'])
                                    <a href="{{ $activity['link'] }}" 
                                        class="text-primary">{{ $activity['title'] }}</a>.
                                @endif
                            </li>
                    @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="trk-card height-100">
                <div class="trk-card__header d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h5>Top Performig pages</h5>
                        <p>Show pages performance</p>
                    </div>
                    <div>
                        <a href="#" class="btn btn-primary">PDF Report</a>
                    </div>
                </div>
                <div class="trk-card__body">
                    <div class="table-responsive">
                        <table class="table table-row-dashed align-middle gs-0 gy-4">
                            <thead>
                                <tr class="fs-7 fw-semibold border-0 ">
                                    <th class="min-w-200px" colspan="2">LANDING PAGE</th>
                                    <th class="min-w-100px text-end pe-0" colspan="2">CLICKS</th>
                                    <th class="text-end min-w-100px" colspan="2">AVG. POSITION</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-success min-w-50px text-end fw-semibold fs-6">+935</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-1.35</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">job.cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-935</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-success min-w-50px text-end fw-semibold fs-6">+1.35</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">library.cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-success min-w-50px text-end fw-semibold fs-6">+565</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-1.35</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-935</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-success min-w-50px text-end fw-semibold fs-6">+1.35</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">job.cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-935</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-1.35</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">library.cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-success min-w-50px text-end fw-semibold fs-6">+375</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-success min-w-50px text-end fw-semibold fs-6">+1.35</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="" colspan="2">
                                        <a href="#" class=" fw-semibold  mb-1 fs-6">job.cuet.ac.bd</a>
                                    </td>

                                    <td class="pe-0" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class=" fw-semibold fs-6">1,256</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-935</span>
                                        </div>
                                    </td>

                                    <td class="" colspan="2">
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="text-gray-900 fw-semibold fs-6">2.63</span>
                                            <span class="text-danger min-w-50px text-end fw-semibold fs-6">-1.35</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>




        <div class="col-lg-6">
            <div class="trk-card height-100">
                <div class="trk-card__header">
                    <div>
                        <h5>Visitors</h5>
                        <p>
                            All visitors tracking
                        </p>
                    </div>
                </div>
                <div class="trk-card__body">
                    <div id="areaChart2">
                    </div>
                </div>
            </div>
        </div>




        <div class="col-lg-6">
            <div class="trk-card height-100">
                <div class="trk-card__header">
                    <div>
                        <h5>Performance</h5>
                        <p> Show performance </p>
                    </div>
                </div>
                <div class="trk-card__body">
                    <div id="barChart1">
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection


