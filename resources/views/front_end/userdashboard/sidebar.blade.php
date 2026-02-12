 <div class="sidebar">
     <div class="sidebar-top">
    
         <div class="sidebar-profile-img">
             <img src="{{ get_uploaded_image_url(Auth::user()->user_image,'user_image_upload_dir','front_end/assets/images/placeholder/profile.webp') }}"
                 alt="Profile Image" id="previewImage">
 <input type="file" id="profileImageInput" class="profile-img-file" style="display: none;"
                 accept="image/*">
             <button type="button" class="profile-img-btn" id="triggerUpload">
                 <i class="far fa-camera"></i>
             </button>

            
         </div>
         <h5>{{ Auth::user()->name }}</h5>
         <p>{{ Auth::user()->email }}</p>
     </div>
     <ul class="sidebar-list">
         <li>
             <a class="{{ request()->routeIs('userdashboard') ? 'active' : '' }}" href="{{ route('userdashboard') }}">
                 <i class="far fa-gauge-high"></i> Dashboard
             </a>
         </li>

         <li>
             <a class="{{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">
                 <i class="far fa-user"></i> My Profile
             </a>
         </li>

         <li>
             <a class="{{ request()->routeIs('orders') ? 'active' : '' }}" href="{{ route('orders') }}">
                 <i class="far fa-shopping-bag"></i> My Orders
                 <span class="badge badge-danger">{{ Auth::user()->product_orders()->count() }}</span>
             </a>
         </li>

         <li>
             <a class="{{ request()->is('my-wishlist') ? 'active' : '' }}" href="{{ route('wishlist') }}">
                 <i class="far fa-heart"></i> My Wishlist
                 <span class="badge badge-danger">{{count(Auth::user()->wishlists)}}</span>
             </a>
         </li>

         <li>
             <a class="{{ request()->routeIs('address') ? 'active' : '' }}" href="{{ route('address') }}">
                 <i class="far fa-location-dot"></i> Address List
             </a>
         </li>

         <li>
             <a href="javascript:void(0);" id="logoutBtn">
    <i class="far fa-sign-out"></i> Logout
</a>
<form id="logoutForm" action="{{ route('logout') }}" method="get" style="display: none;">
    @csrf
</form>
         </li>
     </ul>

 </div>

 <!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutConfirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutConfirmModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to log out?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmLogout">Logout</button>
      </div>
    </div>
  </div>
</div>

@push('script')
    <script>
        $('#logoutBtn').on('click', function () {
    $('#logoutConfirmModal').modal('show');
});

$('#confirmLogout').on('click', function () {
    $('#logoutForm').submit();
});

//         $('#triggerUpload').on('click', function () {
//     $('#profileImageInput').click();
// });

$('#profileImageInput').on('change', function () {
    let file = this.files[0];
    if (!file) return;

    let formData = new FormData();
    formData.append('profile_image', file);
    formData.append('_token', '{{ csrf_token() }}');

    $.ajax({
        url: "{{ route('user.profile.upload') }}", // define this route in web.php
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            // Optional: Show loader or disable button
        },
        success: function (response) {
            if (response.success) {
                $('#previewImage').attr('src', response.image_url); // Preview updated image
                toastr.success('Profile image updated.');
            } else {
                toastr.error(response.message || 'Upload failed.');
            }
        },
        error: function (xhr) {
            let errorMsg = xhr.responseJSON?.message || 'Something went wrong';
            toastr.error(errorMsg);
        }
    });
});

    </script>
@endpush