@extends('admin.layouts.app') @section('title')
<title>Order List - {{general()->title}} | {{general()->subtitle}}</title>
@endsection @push('css')
<style type="text/css"></style>
@endpush @section('contents')


<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Order Manage</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard </a></li>
                    <li class="breadcrumb-item active">Order Manage</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 mb-md-0 mb-2">
        <div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
            <a class="btn btn-outline-primary" href="{{route('admin.orders')}}"><i class="fa fa-list"></i> Back</a>
            <a class="btn btn-success" href="{{route('admin.invoice',$order->id)}}"><i class="fa fa-print"></i> Invoice</a>
            <a class="btn btn-outline-primary" href="{{route('admin.ordersManage',$order->id)}}">
                <i class="fa-solid fa-rotate"></i>
            </a>
        </div>
    </div>
</div>


<div class="content-body">
    <!-- Basic Elements start -->
    <section class="basic-elements">
        <div class="row">
            <div class="col-md-12">
            	<div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Customer Info</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                        	<div class="row">
                        		<div class="col-md-6">
                        			<table class="table table-borderless">
                        			    <tr>
		                        			<th>INVOICE:</th>
		                        			<td>{{$order->invoice}}</td>
		                        		</tr>
		                        		
		                        		<tr>
		                        			<th>Name:</th>
		                        			<td>{{$order->name}}</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Mobile:</th>
		                        			<td>{{ $order->mobile}}</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Billing & Shipping:</th>
		                        			<td>{{$order->address}}</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Delivery Area:</th>
		                        			<td>{{$order->area_name}}</td>
		                        		</tr>
		                        	</table>
                        		</div>
                        		<div class="col-md-6">
                        			<table class="table table-borderless">
		                        		<tr>
		                        			<th>Grand Total:</th>
		                        			<td>{{priceFullFormat($order->grand_total)}}</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Paid:</th>
		                        			<td>{{priceFullFormat($order->paid_amount)}}</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Due:</th>
		                        			<td>{{priceFullFormat($order->due_amount)}}</td>
		                        		</tr>
		                        		@if($order->extra_amount > 0)
		                        		<tr>
		                        			<th>Advence:</th>
		                        			<td>{{priceFullFormat($order->extra_amount)}}
		                        			
		                        			
		                        			</td>
		                        		</tr>
		                        		@endif
		                        		
		                        		<tr>
		                        			<th>Payment:</th>
		                        			<td>
		                        			    @if($order->payment_status=='partial')
								                <span class="badge badge-success" style="background:#ff9800;">{{ucfirst($order->payment_status)}}</span>
								                @elseif($order->payment_status=='paid')
								                <span class="badge badge-success" style="background:#673ab7;">{{ucfirst($order->payment_status)}}</span>
								                @else
								                <span class="badge badge-success" style="background:#f44336;">{{ucfirst($order->payment_status)}}</span>
								                @endif
		                        			</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Order Status:</th>
		                        			<td>
		                        			    @if($order->payment_method==null)
									            <span class="badge badge-success" style="background:#ff5722;">Pending Payment</span>
									            @else
									            @if($order->order_status=='confirmed')
									            <span class="badge badge-success" style="background:#e91e63;">{{ucfirst($order->order_status)}}</span>
									            @elseif($order->order_status=='shipped')
									            <span class="badge badge-success" style="background:#673ab7;">{{ucfirst($order->order_status)}}</span>
									            @elseif($order->order_status=='delivered')
									            <span class="badge badge-success" style="background:#1c84c6;">Comleted</span>
									            @elseif($order->order_status=='cancelled')
									            <span class="badge badge-success" style="background:#f44336;">{{ucfirst($order->order_status)}}</span>
									            @else
									            <span class="badge badge-success" style="background:#ff9800;">{{ucfirst($order->order_status)}}</span>
									            @endif
									            @endif
		                        			    
		                        			</td>
		                        		</tr>
		                        		<tr>
		                        			<th>Date:</th>
		                        			<td>{{$order->created_at->format('d-m-Y')}}</td>
		                        		</tr>
		                        	</table>
                        		</div>
                        		<div class="col-md-12">
                        		    <p><b>Order Note:</b></p>
                        		    <div>
                        		        {!!$order->note!!}
                        		    </div>
                        		</div>
                        	</div>
                        	
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;">
                        <h4 class="card-title">Orders Item</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                        	<form class="form-inline" method="post" action="{{route('admin.ordersManageUpdate',$order->id)}}">
					                @csrf
					                <input type="hidden" value="orderUpdate" name="actionType">
					                <div class="table-responsive m-t">
					                    <table class="table table-sm table-bordered table-striped">
					                        <thead>
					                            <tr>
					                                <th style="min-width: 50px;width: 50px;">SL</th>
					                                <th style="min-width: 70px;width: 70px;">Image</th>
					                                <th style="min-width: 300px;">Items</th>
					                                <th style="width: 250px;">Order Status</th>

					                            </tr>
					                        </thead>
					                        <tbody>

					                            @foreach($order->items as $i=>$item)
					                            <tr>
					                                <td>{{ $i+1 }}</td>
					                               
					                                <td>

					                                  @if($item->product)
					                                    <img src="{{asset($item->product?->image())}}" style="max-height: 40px;max-width: 100%;">
					                                  @endif
					                                </td>
					                                
					                                <td>
					                                  <div><strong>{{ $item->product_name }}</strong></div>
					                                  <small>
					                                    ID:{{ $item->product_id }}
					                                    
					                                    @if($item->color)
					                                    , Color: {{ $item->color }} 
					                                    @endif
					                                    
					                                    @if($item->bar_code)
					                                    , BarCode: {{ $item->bar_code }} 
					                                    @endif
					                                    
					                                    @if($item->sku_code)
					                                    , SKU: {{ $item->sku_code }} 
					                                    @endif
					                                    
					                                    @if($item->weight_unit && $item->weight_amount)
					                                    , Weight: {{ $item->weight_amount }} {{ $item->weight_unit }} 
					                                    @endif
					                                    
					                                    @if($item->dimensions_unit && $item->dimensions_length || $item->dimensions_width  || $item->dimensions_height )
					                                    , Dimensions($item->dimensions_unit): L-{{ $item->dimensions_length }} W-{{ $item->dimensions_width }} H-{{ $item->dimensions_height }}
					                                    @endif

					                                    @if($item->size)
					                                    , Size: {{ $item->size }}
					                                    @endif
					                                    </small>
					                                    @if($item->returnItems->count() > 0)
					                                    @if($item->return_type)
					                                    <span class="badge badge-info" style="background: #ff9800;">Return</span>
					                                    @else
					                                    <span class="badge badge-primary" style="background: #ff5722;">Cancel</span>
					                                    @endif
					                                    @endif
					                                </td>
					                                 <td>
					                                   QTY: {{ $item->quantity }} / {{priceFullFormat($item->price)}}<br>
					                                  Total: {{ priceFullFormat($item->total_price) }}
					                                </td>
					                        </tr>
					                       
					                        @endforeach


					                    </tbody>

					                    <thead>
					                        <tr>
					                            <th></th>
					                            <th></th>
					                            <th>
					                                
					                            </th>
					                            <th>
					                                {{--@if($order->tracking_id)
                                    			          @php
                                                            $courierInfo = json_decode($order->courier_data, true);
                                                            $status = $courierInfo['data']['order_status'] ?? null;
                                                        @endphp
                                    			        <b>{{$order->courier_by}}</b> - Status: {{ $status?:$order->courier_status }} <br>
                                    			        <b>ID:</b> 
                                    			        <a href="https://merchant.pathao.com/public-tracking?consignment_id={{$order->tracking_id}}&phone={{$order->mobile}}" target="_blank">
                                    			         {{$order->tracking_id}} Pathao
                                    			         </a>
                                    			    @else
    					                                @if(!empty($stores))
    					                                <div style="margin-bottom:5px;">
    					                                <label style="text-align: left;display: block;">Patho Store</label>
    					                                <select class="form-control" style="width: 250px;height: 35px;" name="store_id">
                                                            @foreach($stores as $store)
                                                            <option value="{{$store['id']}}">{{$store['name']}}</option>
                                                            @endforeach
                                                        </select>
    					                                </div>
                                                        <div style="margin-bottom:5px;">
                                                        <input class="form-control"  placeholder="Enter Address" name="address" style="width: 100%;" value="{{$order->address}}">
                                                        </div>
                                                        <div style="margin-bottom:5px;">
                                                        <textarea  class="form-control" name="instruction" style="width: 100%;" placeholder="Instruction">{{$order->instruction}}</textarea>
                                                        </div>
    					                                @endif
					                                @endif--}}
					                                
                                                <label style="text-align: left;display: block;">Order Status</label>
					                            <div class="input-group input-group-sm">

					                              <select class="form-control mb-1" name="order_status" id="order_status" style="width: 250px;border: 2px solid #009688;height: 35px;">
					                                @if($order->order_status == 'pending')
					                                <option {{ $order->order_status == 'pending' ? 'selected' : '' }} value="pending">Pending</option>
					                                <option {{ $order->order_status == 'confirmed' ? 'selected' : '' }} value="confirmed">Confirmed</option>
					                                <option {{ $order->order_status == 'cancelled' ? 'selected' : '' }} value="cancelled">Cancelled</option>
					                                @elseif($order->order_status=='confirmed')
					                                <option {{ $order->order_status == 'confirmed' ? 'selected' : '' }} value="confirmed">Confirmed</option>
					                                <option {{ $order->order_status == 'shipped' ? 'selected' : '' }} value="shipped">Shipped</option>
					                                <option {{ $order->order_status == 'cancelled' ? 'selected' : '' }} value="cancelled">Cancelled</option>
					                                @elseif($order->order_status=='shipped')
					                                <option {{ $order->order_status == 'shipped' ? 'selected' : '' }} value="shipped">Shipped</option>
					                                <option {{ $order->order_status == 'delivered' ? 'selected' : '' }} value="delivered">Completed</option>
					                                <option {{ $order->order_status == 'cancelled' ? 'selected' : '' }} value="cancelled">Cancelled</option>
					                                @elseif($order->order_status=='delivered')
					                                <option {{ $order->order_status == 'delivered' ? 'selected' : '' }} value="delivered">Completed</option>
					                                @elseif($order->order_status=='cancelled')
					                                <option {{ $order->order_status == 'cancelled' ? 'selected' : '' }} value="cancelled">Cancelled</option>
					                                @elseif($order->order_status=='returned')
					                                <option {{ $order->order_status == 'returned' ? 'selected' : '' }} value="returned">Returned</option>
					                                @endif
					                            </select>
					                        </div>
					                        <label style="text-align: left;display: block;" >Payment Status</label>
					                        <select class="form-control mb-1" name="payment_status" id="payment_status" style="width: 250px;border: 2px solid #009688;height: 35px;">
					                                <option {{ $order->order_status == 'unpaid' ? 'selected' : '' }} value="unpaid">Unpaid</option>
					                                <option {{ $order->order_status == 'paid' ? 'selected' : '' }} value="paid">Paid</option>
					                         </select>
					                         {{--
					                         <div class="input-group input-group-sm" style="width: 250px;">
					                            <label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="order_sms"> Send SMS</label>
					                            <label style="cursor: pointer;padding: 0 5px;"><input type="checkbox" name="order_mail"> Send Mail</label>
					                        </div>
					                        --}}
					                        <div class="form-group">
					                            <button class="btn btn-success" type="submit" style="width: 100%;background-color: #e91e63 !important;border-color: #e91e63;">
					                            <i class="fa fa-check"></i>
					                            Order Update
					                           </button>
					                        </div>
					                 
					                </th>
					            </tr>
					        </thead>
					    </table>
					</div><!-- /table-responsive -->
					</form>
                        </div>
                    </div>
                </div>
                
                {{--
                <div class="card">
                    <div class="card-header" style="border-bottom: 1px solid #e3ebf3;padding: 1rem;">
                        <div class="row">
                        	<div class="col-md-6">
                        		<h4 class="card-title" style="padding: 5px;">Order Payment</h4>
                        	</div>
                        	<div class="col-md-6">
                        		<div class="left-tools" style="text-align: right;">
                        			<button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#payment" style="padding: 8px 15px;border-radius: 0;"> <i class="fas fa-money"></i> payment</button>
                        		</div>
                        	</div>
                        </div>
                        
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                        	<h4>All Transections:</h4>
                            <table class="table table-bordered">
                                <tr>
                                    <th style="min-width:150px;">Billing By</th>
                                    <th style="min-width:300px;">Billing Info</th>
                                    <th style="min-width:300px;">Note</th>
                                    <th style="min-width:150px;">Amount</th>
                                </tr>
                               @foreach($order->transectionsAll as $i=>$transection)
                               <tr>
                                <td>
                                    <b>TNX:</b> {{$transection->transection_id}}<br>
                                    <b>Method:</b> {{$transection->methodOption?$transection->methodOption->name:''}}<br>
                                    
                                    <b>Date:</b> {{$transection->created_at->format('Y-m-d h:i A')}}
                                </td>
                                <td>
                                    <b>Name:</b> {{$transection->billing_name}} <br>
                                    <b>Mobile:</b> {{$transection->billing_mobile}} <br>
                                    <b>E-mail:</b> {{$transection->billing_email}} <br>
                                </td>
                                <td>
                                    <b>Type: </b>@if($transection->type==1)
                                    <span class="badge badge-success" style="background:#00bcd4;">Recharge</span>
                                    @elseif($transection->type==2)
                                    <span class="badge badge-success" style="background:#ff9800;">Re-fund Order</span>
                                    @else
                                    <span class="badge badge-success" style="background:#8bc34a;">Order Payment</span>
                                    @endif <br>
                                    <b>Address:</b> {{$transection->billing_address}}<br>
                                    <b>Note:</b> {{$transection->billing_note}}
                                </td>
                                <td>{{$transection->currency}} {{number_format($transection->amount,2)}}
                                    <br>
                                    <b>Status:</b> {{ucfirst($transection->status)}}
                                </td>
                               </tr>
                               @endforeach
                               @if($order->transectionsAll->count()==0)
                               <tr>
                                   <td colspan="4">
                                       
                                       <center>
                                           <span>No Transection</span>
                                       </center>
                                   </td>
                               </tr>
                               @endif
                            </table>
                        </div>
                    </div>
                </div>
                --}}
            </div>
        </div>
    </section>
</div>


{{--
 <!-- Modal -->
 <div class="modal fade text-left" id="payment">
   <div class="modal-dialog" role="document">
	 <div class="modal-content">
	 	<form action="{{route('admin.ordersManageUpdate',$order->id)}}" method="post">
	   		@csrf
	   	<input type="hidden" value="payment" name="actionType">
	   <div class="modal-header">
		 <h4 class="modal-title" id="myModalLabel1">Payment</h4>
		 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		   <span aria-hidden="true">&times; </span>
		 </button>
	   </div>
	   <div class="modal-body">
	   		<div class="form-group">
	   		    <input type="hidden" name="type" value="1" class="paymentType"  checked="">
	   		</div>
	   		<div class="form-group">
	   		    <label>Amount</label>
	   		    <input type="number" class="form-control PayAmount" name="amount" placeholder="Enter Amount" value="{{$order->due_amount?:''}}">
	   		</div>
	   		<div class="form-group">
	   		    <label>Method</label>
	   		    <div class="input-group">
	   		    <select class="form-control paymentMethod" name="method" required="">
	   		       @foreach($methods as $method)
                       <option value="{{$method->id}}" >{{$method->name}}</option>
                    @endforeach
	   		    </select>
	   		    <select class="form-control paymentOption" name="option" required="">
	   		        
	   		        @if($options)
    	   		        @foreach($options as $option)
                           <option value="{{$option->id}}" >{{$option->name}}</option>
                        @endforeach
	   		        @endif
	   		        
	   		    </select>
	   		    </div>
	   		</div>
	   		<div class="form-group">
	   		    <label>Note</label>
	   		    <textarea name="note" class="form-control" placeholder="Write Note.."></textarea>
	   		</div>
	   </div>
	   <div class="modal-footer">
		 <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close </button>
		 <button type="submit" class="btn btn-primary">Submit</button>
	   </div>
	   </form>
	 </div>
   </div>
 </div>
 --}}

@endsection 

@push('js')

<script>
    $(document).ready(function(){
        $('.paymentType').click(function(){
            var amount =$(this).data('amount');
            
            if(amount==0){
                amount='';
            }
            
            
            $('.PayAmount').val(amount);

        });
    });
</script>

@endpush