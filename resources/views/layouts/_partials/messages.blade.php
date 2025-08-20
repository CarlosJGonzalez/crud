@if( $message = Session::get('success'))
    <div style="background-color: green; color: white; margin:25px; padding: 10px;">{{ $message }}</div>
@endif

@if( $message = Session::get('danger'))
    <div style="background-color: red; color: white; margin:25px; padding: 10px;">{{ $message }}</div>
@endif