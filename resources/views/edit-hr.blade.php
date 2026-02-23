<form method="POST" action="{{ route('hr.update', $hr->id) }}">
    @csrf

    <label>Name</label>
    <input type="text" name="name" value="{{ $hr->name }}">

    <label>Email</label>
    <input type="email" name="email" value="{{ $hr->email }}">

    <label>Phone</label>
    <input type="text" name="phone" value="{{ $hr->phone }}">

    <button type="submit">Update HR</button>
</form>
