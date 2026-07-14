<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to SimBrief...</title>
    <style>
        body { background: #f4f7f6; font-family: sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .loader { text-align: center; }
        .spinner { border: 4px solid #f3f3f3; border-top: 4px solid #3498db; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 20px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body onload="document.getElementById('simbrief-form').submit()">
    <div class="loader">
        <div class="spinner"></div>
        <p>Connecting to SimBrief Dispatch Services...</p>
    </div>

    <form id="simbrief-form" action="https://www.simbrief.com/system/dispatch.php" method="POST" style="display:none;">
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="hidden" name="orig" value="{{ $bid->flight->dpt_airport_id }}">
        <input type="hidden" name="dest" value="{{ $bid->flight->arr_airport_id }}">
        <input type="hidden" name="callsign" value="{{ $bid->flight->airline->code ?? '' }}{{ $bid->flight->callsign ?: $bid->flight->ident }}">
        <input type="hidden" name="reg" value="{{ $bid->aircraft->registration ?? '' }}">
        <input type="hidden" name="pax" value="{{ $pax }}">
        <input type="hidden" name="cargo" value="{{ $cargo }}">
        <input type="hidden" name="units" value="KGS">
        <input type="hidden" name="action" value="newflight">
    </form>
</body>
</html>
