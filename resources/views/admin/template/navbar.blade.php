<form method="POST" action="{{ route('signout') }}">
    @csrf
    <button type="submit" class="flex w-full items-center px-4 py-2 hover:bg-gray-100">
        <i class="fa fa-sign-out-alt mr-2"></i> Logout
    </button>
</form>