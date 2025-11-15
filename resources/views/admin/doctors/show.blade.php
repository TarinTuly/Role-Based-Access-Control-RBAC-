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
                            @can('doctor-update')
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
    <span class="crud-view__item-title">Title:</span>
    <span class="crud-view__item-content">{{ $data->title}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Degree:</span>
    <span class="crud-view__item-content">{{ $data->degree}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Institute:</span>
    <span class="crud-view__item-content">{{ $data->institute}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Medical Field:</span>
    <span class="crud-view__item-content">{{ $data->medical_field}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Chamber Address:</span>
    <span class="crud-view__item-content">{{ $data->chamber_address}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Experience Year:</span>
    <span class="crud-view__item-content">{{ $data->experience_year}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Consultation Fee:</span>
    <span class="crud-view__item-content">{{ $data->consultation_fee}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Followup Fee:</span>
    <span class="crud-view__item-content">{{ $data->followup_fee}}</span>
</li>
<li class="crud-view__item">
    <span class="crud-view__item-title">Is 24 7:</span>
    <span class="crud-view__item-content">{{ $data->is_24_7}}</span>
</li>

<li class="crud-view__item">
    <span class="crud-view__item-title">Gender:</span>
    <span class="crud-view__item-content">
                    {{ $data->gender}}            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">User:</span>
    <span class="crud-view__item-content">
                                        
                {{$data->user?->name}}            
                
            </span>
</li><li class="crud-view__item">
    <span class="crud-view__item-title">About:</span>
    <span class="crud-view__item-content">{!! $data->about!!}</span>
</li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
