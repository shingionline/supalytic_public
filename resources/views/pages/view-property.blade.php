@extends('layouts.view')

@section('content')
<div class="container pb-4">
      
    <view-property-status property_id="{{ $id }}" user="{{ $user }}"></view-property-status>
        
          <div class="row">
              
              <div class="col-md-8">
              <view-property-left property_id="{{ $id }}" user="{{ $user }}"></view-property-right>
              </div>  
  
              <div class="col-md-4">

              <view-property-right property_id="{{ $id }}" user="{{ $user }}"></view-property-right>

        </div>
    </div>
  
</div>
@endsection
