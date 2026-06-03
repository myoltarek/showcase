<div id="store_or_update_modal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header py-2">
                <h5 class="modal-title"></h5>

                <button type="button"
                        class="btn-close shadow-none"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">
                <form id="store_or_update_form" method="POST">
                    @csrf

                    <input type="hidden" name="update_id" id="update_id">

                    <x-form.inputbox name="name" labelName="Name" required="required" />
                    <x-form.inputbox type="email" name="email" labelName="Email" required="required" />
                    <x-form.inputbox type="password" name="password" labelName="Password" required="required" />
                    <x-form.inputbox type="password" name="password_confirmation" labelName="Confirm Password" required="required" />

                    <x-form.selectbox name="role_id" labelName="Role" required="required">
                        <option value="">Select Role</option>
                        @foreach ($roles as $value)
                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                        @endforeach
                    </x-form.selectbox>

                </form>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer pt-0 border-0">
                <button type="button"
                        class="btn btn-sm btn-danger rounded-0"
                        data-bs-dismiss="modal">
                    Close
                </button>

                <button type="button"
                        class="btn btn-sm btn-primary rounded-0"
                        id="save-btn">
                </button>
            </div>

        </div>
    </div>
</div>
