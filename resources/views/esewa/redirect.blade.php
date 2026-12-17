<!DOCTYPE html>
<html>
    <body onload="document.getElementById('eform').submit()">
        <form id="eform" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
            @foreach($payloads as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">            
            @endforeach
        </form>
    </body>
    <p>Redirecting to eSewa</p>
</html>