@if(session()->has('message'))
    <div class="toast align-items-center border-3 border-info text-bg-primary position-fixed top-0 end-0 mt-2 me-2 p-2"
        id="toastMessage" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 100;">
        <div class="d-flex">
            <div class="toast-body d-flex flex-column gap-1">
                <div class="fs-5">
                    <i class="bi bi-controller"></i> <span>Message</span>
                </div>
                <div class="fw-bold">
                    {{session('message')}}
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
@endif