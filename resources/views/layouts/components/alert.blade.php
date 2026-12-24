@if (session('message'))
<div class="alert {{ session('type') }}" id="alert-response">
    <div class="content pt-0 pl-4">
        <div class="row">
            <div class="col-11 pl-0">
                {{ session('message') }}
            </div>
            <div class="col-1 text-right p-0">
                <button type="button" class="btn-block-option p-0" onclick="$('#alert-response').slideToggle('fast')">
                    <i class="fa fa-fw fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endif