@extends('admin.layouts.master')

@section('title')
    {{$page_title}}
@endsection

@section('container')
        <div class="row">
            <div class="col-lg-12">
                <div class="trk-card">
                    <div class="trk-card__header d-flex justify-content-between">
                        <div class="trk-card__title">
                            <h5>{{$info->title}}</h5>
                        </div>
                        <div class="float-right">
                            @can('user-update')
                                <a href="{{ route($info->first_button_route,$id)}}" class="btn btn-primary">
                                    <i class="flaticon2-add"></i>
                                    {{$info->first_button_title}}
                                </a>
                            @endcan
                            <a href="{{ route($info->second_button_route) }}" class="btn btn-warning">
                                <i class="flaticon2-add"></i>
                                {{ $info->second_button_title }}
                            </a>
                        </div>
                    </div>
                    <div class="trk-card__body">
                        <div class="trk-card__body-text">
                            <ul class="crud-view mt-4">
                                <li class="crud-view__item">
    <span class="crud-view__item-title">Email:</span>
    <span class="crud-view__item-content">{{ $data->email}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Password:</span>
    <span class="crud-view__item-content">{{ $data->password}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Full Name:</span>
    <span class="crud-view__item-content">{{ $data->full_name}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Phone Number:</span>
    <span class="crud-view__item-content">{{ $data->phone_number}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Otp:</span>
    <span class="crud-view__item-content">{{ $data->otp}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Timezone Code:</span>
    <span class="crud-view__item-content">{{ $data->timezone_code}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Timezone Utc:</span>
    <span class="crud-view__item-content">{{ $data->timezone_utc}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Address:</span>
    <span class="crud-view__item-content">{{ $data->address}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Area:</span>
    <span class="crud-view__item-content">{{ $data->area}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">City:</span>
    <span class="crud-view__item-content">{{ $data->city}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Country:</span>
    <span class="crud-view__item-content">{{ $data->country}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Division:</span>
    <span class="crud-view__item-content">{{ $data->division}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Dob:</span>
    <span class="crud-view__item-content">{{ date('d M Y',strtotime($data->dob))}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Is Profile Created:</span>
    <span class="crud-view__item-content">{{ $data->is_profile_created}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Is Information Completed:</span>
    <span class="crud-view__item-content">{{ $data->is_information_completed}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Is Active:</span>
    <span class="crud-view__item-content">{{ $data->is_active}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Is Verified:</span>
    <span class="crud-view__item-content">{{ $data->is_verified}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Gender:</span>
    <span class="crud-view__item-content">
                    {{ $data->gender}}            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Usertype:</span>
    <span class="crud-view__item-content">
                    {{ $data->usertype}}            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">Language:</span>
    <span class="crud-view__item-content">
                {{ $data->language}}        </span>
</li>


                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
