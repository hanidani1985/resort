<div class="modal-header">
    <h5 class="modal-title">
        <i class="zwicon-edit-circle" style="font-size: 2rem"></i> Show "{{substr(str_replace('-', '.', $event->start_date), 5).'-'.substr(str_replace('-', '.', $event->end_date), 5)}}" reservation data
    </h5>
</div>
<form action="{{route('reservations.update', $event->id)}}" method="post" class="mt-3">
    @csrf
    @method('PUT')
    @php
        $priceRow = $event->prices;
        $priceValue = optional($priceRow)->price ?? $event->price ?? 0;
        $taxValue = optional($priceRow)->tax ?? 0;
        $chanelCommission = optional($priceRow)->chanel_comission ?? 0;
        $managementCommission = optional($priceRow)->managment_comission ?? 0;
        $ownerProfit = optional($priceRow)->owner_profit ?? 0;
    @endphp
    <div class="col">
        <table class="table table-bordered mb-4">
            <tbody>
                <tr>
                    <td>Reservation ID:</td>
                    <td class="text-primary">#{{$event->id}}</td>
                </tr>
                <tr>
                    <td>Apartment:</td>
                    <td>{{$event->persons}}</td>
                </tr>
                <tr>
                    <td>Start date:</td>
                    <td>{{$event->start_date}}</td>
                </tr>
                <tr>
                    <td>End date:</td>
                    <td>{{$event->end_date}}</td>
                </tr>

                <tr>
                    <td>Price:</td>
                    @if(Auth::user()->hasPermissionTo('resortdata edit'))
                        <td>
                            <div class="input-group">
                                <input type="number" step="any" name="price" class="form-control" value="{{$priceValue}}">
                                <div class="input-group-append">
                                    <span class="input-group-text">IDR</span><br>
                                </div>
                            </div>
                        </td>
                    @else
                        <td class="text-warning">{{number_format($priceValue, 2, ',', ' ')}} IDR</td>
                    @endif
                </tr>
                <tr>
                    <td>Tax ({{$event->resort->tax}}%):</td>
                    <td class="text-danger">{{number_format($taxValue, 2, ',', ' ')}}  IDR</td>
                </tr>
                <tr>
                    <td>Booking chanel:</td>
                    @if(Auth::user()->hasPermissionTo('resortdata edit'))
                        <td>
                            <select class="form-control" name="chanel_id">
                                @foreach($chanels as $chanel)
                                    <option value="{{$chanel->id}}" @if(optional($event->chanel)->id == $chanel->id) selected @endif>{{$chanel->name}}</option>
                                @endforeach
                            </select>
                        </td>
                    @else
                        <td>{{optional($event->chanel)->name ?? '—'}}</td>
                    @endif
                </tr>
                <tr>
                    <td>Booking commission ({{optional($event->chanel)->comission ?? 0}})%</td>
                    <td class="text-danger">{{number_format($chanelCommission, 2, ',', ' ')}} IDR</td>
                </tr>
                <tr>
                    <td>Managment commission ({{$event->resort->comission}}%):</td>
                    <td class="text-danger">{{number_format($managementCommission, 2, ',', ' ')}} IDR</td>
                </tr>
                <tr>
                    <td>Owner's revenue:</td>
                    <td class="text-success">{{number_format($ownerProfit, 2, ',', ' ')}} IDR</td>
                </tr>
                @if(Auth::user()->hasPermissionTo('resortdata edit'))
                    <tr>
                        <td>Paid from the chanel:</td>
                        <td>
                            <select class="form-control" name="payed">
                                <option value="0" @if($event->status == 0) selected @endif>NONE</option>
                                <option value="1" @if($event->status == 1) selected @endif>PARTIAL</option>
                                <option value="2" @if($event->status == 2) selected @endif>FULL</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">Managment comment:</td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <textarea class="form-control" name="description">{{$event->description}}</textarea>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-theme" data-dismiss="modal">Close</button>
        @if(Auth::user()->hasPermissionTo('resortdata edit'))
            <button type="submit" class="btn btn-theme btn-outline-success">Update</button>
        @endif
    </div>
</form>
