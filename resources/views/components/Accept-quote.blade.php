<div class="container">
    <div class="row justify-content-center">
      <div class="col">
        <div class="row pb-3">
          <div class="col">
            <h5>Accept quote</h5>
            <p class="mb-0">{{ $project->title }}</p>
        </div>
        <div class="col text-right">
            <p class="mb-0"><a href="/projects/view/{{ $project->id }}/0" class="btn btn-danger"><i class="fa-solid fa-arrow-left mr-2"></i>Back to project</a></p>
        </div>
        </div>

        <stripe-payment :project="{{ $project }}" :user="{{ $user }}" :cards="{{ $cards }}"></stripe-payment>

      </div>
    </div>
  </div>