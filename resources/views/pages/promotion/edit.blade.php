@extends('layouts.default')

@section('page-title')
<h1 class="ms-2 mb-0 text-main-color-2" id="promotion-page-title">
    Edit {{ $promotion['code'] }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <form novalidate class="bs-validate" id="promotion-create-form" method="POST" action="{{ route('promotion-update') }}" enctype="multipart/form-data">
            <input type="hidden" name="id" value="{{ $promotion['id'] }}">
            @csrf
            <fieldset id="promotion-create">
                <div class="row mb-2">
                    <label class="col-12 col-md-3 col-form-label-sm">Title <strong class="text-danger">*</strong></label>
                    <div class="col-12 col-md-7">
                        <textarea class="form-control form-control-sm" rows="4" name="title">
                        {{ $promotion['title'] }}
                        </textarea>
                    </div>

                </div>
                <div class="mb-3 row">
                    <label class="col-sm-12 col-lg-3 col-form-label-sm fw-bold">Code <strong class="text-danger">*</strong></label>
                    <div class="col-sm-12 col-lg-4">
                        <input required type="text" class="form-control form-control-sm" name="code" value="{{ $promotion['code'] }}">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-12 col-lg-3 col-form-label-sm fw-bold">Discount <strong class="text-danger">*</strong></label>
                    <div class="col-sm-6 col-lg-4">
                        <input required type="number" class="form-control form-control-sm text-center" name="discount" id="discount" value="{{ $promotion['discount'] }}">
                    </div>
                    <div class="col-sm-4 col-lg-3">
                        <select required class="form-select form-select-sm text-center" name="discount_type" id="discount_type">
                            <option value="PERCENT" @if ($promotion['discount_type']=='PERCENT' ) selected @endif>%</option>
                            <option value="THB" @if ($promotion['discount_type']=='THB' ) selected @endif>THB</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-12 col-lg-3 col-form-label-sm fw-bold">Usage <strong class="text-danger">*</strong></label>
                    <div class="col-sm-12 col-lg-4">
                        <input required type="number" class="form-control form-control-sm" name="times_use_max" value="{{ $promotion['times_use_max'] }}">
                    </div>
                </div>
                <div class="row">
                    <label class="col-12 col-md-3 col-form-label-sm">Depart Date Range <strong class="text-danger">*</strong></label>
                    <div class="col-12 col-lg-4 mb-2">
                        <input autocomplete="off" type="text" name="daterange" id="daterange" required class="form-control form-control-sm rangepicker" data-bs-placement="left" data-ranges="false" data-date-start="{{ date('d/m/Y', strtotime($promotion['depart_date_start'])) }}" data-date-end="{{ date('d/m/Y', strtotime($promotion['depart_date_end'])) }}" data-date-format="DD/MM/YYYY" data-quick-locale='{
		"lang_apply"	: "Apply",
		"lang_cancel" : "Cancel",
		"lang_crange" : "Custom Range",
		"lang_months"	 : ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
		"lang_weekdays" : ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"]
	}'>
                    </div>

                </div>
                <div class="row">
                    <label class="col-12 col-md-3 col-form-label-sm">Booking Date Range <strong class="text-danger">*</strong></label>
                    <div class="col-12 col-lg-4 mb-2">
                        <input autocomplete="off" type="text" name="booking_daterange" id="booking_daterange" required class="form-control form-control-sm rangepicker" data-bs-placement="left" data-ranges="false" data-date-start="{{ date('d/m/Y', strtotime($promotion['booking_start_date'])) }}" data-date-end="{{ date('d/m/Y', strtotime($promotion['booking_end_date'])) }}" data-date-format="DD/MM/YYYY" data-quick-locale='{
		"lang_apply"	: "Apply",
		"lang_cancel" : "Cancel",
		"lang_crange" : "Custom Range",
		"lang_months"	 : ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
		"lang_weekdays" : ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"]
	}'>
                    </div>


                </div>

                <div class="row mb-2">
                    <label class="col-12 col-md-3 col-form-label-sm">Active</label>
                    <div class="col-12 col-md-7">
                        <div class="form-check mb-2">
                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isactive" name="isactive" @if ($promotion['isactive']=='Y' ) checked @endif>
                            <label class="form-check-label" for="isactive">
                                Enable for use (promo code can be applied).
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <label class="col-12 col-md-3 col-form-label-sm">Show</label>
                    <div class="col-12 col-md-7">
                        <div class="form-check mb-2">
                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isshow" name="isshow" @if (($promotion['isshow'] ?? 'N')=='Y' ) checked @endif>
                            <label class="form-check-label" for="isshow">
                                Send to frontend (show on website).
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <label class="col-12 col-md-3 col-form-label-sm">Web Default</label>
                    <div class="col-12 col-md-7">
                        <div class="form-check mb-2">
                            <input class="form-check-input form-check-input-success" type="checkbox" value="N" id="isdefault" name="isdefault" @if ($promotion['isdefault']=='Y' ) checked @endif>
                            <label class="form-check-label" for="isdefault">
                                Default to any booking on Website.
                            </label>
                        </div>
                    </div>
                </div>


                <div class="row mb-2">
                    <label class="col-12 col-md-3 col-form-label-sm">Description</label>
                    <div class="col-12 col-md-7">
                        <textarea name="description" id="description" rows="4" class="form-control">{{ $promotion['description'] }}</textarea>
                    </div>
                </div>
                <div class="row mb-2" style="display: none;">
                    <label class="col-12 col-md-2 col-form-label-sm">Image</label>
                    <div class="col-12 col-md-7">
                        <div class="mb-3">

                            <input type="file" name="image_file" data-file-ext="jpg, png" data-file-max-size-kb-per-file="30000" data-file-ext-err-msg="Allowed:" data-file-size-err-item-msg="File too large!" data-file-size-err-total-msg="Total allowed size exceeded!" data-file-toast-position="bottom-center" data-file-preview-container=".js-file-input-preview-single-container2" data-file-preview-img-height="auto" data-file-preview-show-info="false" data-file-btn-clear="a.js-file-upload-clear2" class="form-control" accept=".png, .jpg, .jpeg">
                            <small class="text-danger">*** image size 700px*330px</small>
                        </div>

                        <div class="js-file-input-preview-single-container2 ms--n6 me--n6 mt-4 hide-empty">
                            <!-- preview container -->
                        </div>

                        <!--
                                                                            clear files button
                                                                            hidden by default
                                                                        -->
                        <div class="mt-1">
                            <a href="#" class="hide js-file-upload-clear2 btn btn-light btn-sm">
                                Remove Image
                            </a>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-4 row">
                    <div class="col-12">
                        <h5 class="text-main-color"><i class="fa-solid fa-route"></i> Promotion code Conditions</h5>
                    </div>
                    <div class="col-sm-12 col-lg-12">
                        <div class="row">
                            <div class="col-12 col-lg-3">
                                <div class="form-floating mb-3">
                                    <select class="form-select" id="trip_type" name="trip_type" aria-label="">
                                        <option value="all">None</option>
                                        @foreach ($tripTypes as $index => $item)
                                        <option value="{{ $index }}" @if ($promotion['trip_type']==$index) selected @endif>{{ $item }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <label for="trip_type">Trip Type</label>
                                </div>
                            </div>

                            <div class="col-12 col-lg-9">
                                <div class="row mb-lg-2">
                                    <div class="col-12 col-lg-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isfreecreditcharge" name="isfreecreditcharge" @checked($promotion['isfreecreditcharge']=='Y' )>
                                            <label class="form-check-label" for="isfreecreditcharge">
                                                Free credit charge
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isfreepremiumflex" name="isfreepremiumflex" @checked($promotion['isfreepremiumflex']=='Y' )>
                                            <label class="form-check-label" for="isfreepremiumflex">
                                                Free premium flex
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-lg-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isfreelongtailboat" name="isfreelongtailboat" @checked($promotion['isfreelongtailboat']=='Y' )>
                                            <label class="form-check-label" for="isfreelongtailboat">
                                                Free Longtail Boat
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isfreeshuttlebus" name="isfreeshuttlebus" @checked($promotion['isfreeshuttlebus']=='Y' )>
                                            <label class="form-check-label" for="isfreeshuttlebus">
                                                Free Shuttle Bus
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input form-check-input-success" type="checkbox" value="Y" id="isfreeprivatetaxi" name="isfreeprivatetaxi" @checked($promotion['isfreeprivatetaxi']=='Y' )>
                                            <label class="form-check-label" for="isfreeprivatetaxi">
                                                Free Private Taxi
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-12 col-lg-6 border-end">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>
                                        <strong>สถานีต้นทาง (Station From)</strong>
                                        <div class="text-muted smaller">ใช้ได้กับสถานีต้นทางที่เลือก</div>
                                    </div>
                                    <a href="#"
                                        data-href="{{ route('promotion.addStation', ['id' => $promotion->id, 'type' => 'STATION_FROM']) }}"
                                        data-ajax-modal-size="modal-lg"
                                        data-ajax-modal-centered="true"
                                        data-ajax-modal-callback-function=""
                                        class="js-ajax-modal btn btn-sm btn-outline-success"
                                        data-ajax-modal-backdrop="static">
                                        <i class="fa-solid fa-square-plus"></i> เลือกสถานี
                                    </a>
                                </div>

                                @if ($promotion->promotionStationFroms->isEmpty())
                                    <p class="text-muted smaller mb-0">ยังไม่จำกัด — ใช้ได้ทุกสถานีต้นทาง</p>
                                @else
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width:40px;">#</th>
                                                <th>Station Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($promotion->promotionStationFroms as $index => $station)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ sprintf('%s - %s', $station->nickname, $station->name) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>
                                        <strong>สถานีปลายทาง (Station To)</strong>
                                        <div class="text-muted smaller">ใช้ได้กับสถานีปลายทางที่เลือก</div>
                                    </div>
                                    <a href="#"
                                        data-href="{{ route('promotion.addStation', ['id' => $promotion->id, 'type' => 'STATION_TO']) }}"
                                        data-ajax-modal-size="modal-lg"
                                        data-ajax-modal-centered="true"
                                        data-ajax-modal-callback-function=""
                                        class="js-ajax-modal btn btn-sm btn-outline-success"
                                        data-ajax-modal-backdrop="static">
                                        <i class="fa-solid fa-square-plus"></i> เลือกสถานี
                                    </a>
                                </div>

                                @if ($promotion->promotionStationTos->isEmpty())
                                    <p class="text-muted smaller mb-0">ยังไม่จำกัด — ใช้ได้ทุกสถานีปลายทาง</p>
                                @else
                                    <table class="table table-sm table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width:40px;">#</th>
                                                <th>Station Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($promotion->promotionStationTos as $index => $station)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ sprintf('%s - %s', $station->nickname, $station->name) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div>
                                        <strong>เส้นทาง (Route)</strong>
                                        <div class="text-muted smaller">ใช้ได้กับเส้นทางที่เลือก</div>
                                    </div>
                                    <a href="#"
                                        data-href="{{ route('promotion.addRoute', ['id' => $promotion->id, 'type' => 'ROUTE']) }}"
                                        data-ajax-modal-size="modal-xl"
                                        data-ajax-modal-centered="true"
                                        data-ajax-modal-callback-function=""
                                        class="js-ajax-modal btn btn-sm btn-outline-success"
                                        data-ajax-modal-backdrop="static">
                                        <i class="fa-solid fa-square-plus"></i> เลือกเส้นทาง
                                    </a>
                                </div>

                                @if (empty($promotionRoutes))
                                    <p class="text-muted smaller mb-0">ยังไม่จำกัด — ใช้ได้ทุกเส้นทาง</p>
                                @else
                                    <table class="table table-sm table-bordered table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width:40px;">#</th>
                                                <th>Partner</th>
                                                <th>Route</th>
                                                <th class="text-center">Arrive/Depart Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($promotionRoutes as $index => $route)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $route->name }}</td>
                                                <td>{{ $route->route_name }}</td>
                                                <td class="text-center">{{ date('H:i', strtotime($route->depart_time)) }}/{{ date('H:i', strtotime($route->arrive_time)) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>


                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-12 text-center">
                        <x-button-submit-loading class="btn-lg w--10 me-5" :form_id="_('promotion-create-form')" :fieldset_id="_('promotion-create')" :text="_('Save')" />
                        <a href="{{ route('promotion-index') }}" class="btn btn-secondary btn-lg w--10">Cancel</a>
                        <small id="user-create-error-notice" class="text-danger mt-3"></small>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
</div>
@stop


@section('script')
<script>
    $(document).ready(function() {
        $('textarea').each(function() {
            $(this).val($(this).val().trim());
        });
    });

</script>
@stop
