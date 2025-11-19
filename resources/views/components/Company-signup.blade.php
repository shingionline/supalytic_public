<div class="row mt-2">
@if (!Auth::check())
    <div class="col text-center px-3 pt-4">
      <a href="/register" class="btn btn-danger">Create New Account</a>
    </div>
@else
<div class="col text-center px-3 pt-4">
   <a href="/projects" class="btn btn-danger">Go to Projects</a>
</div>
@endif
  </div>