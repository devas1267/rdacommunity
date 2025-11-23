@extends('layouts.app')

@section('content')
<h3>Payment</h3>
<button id="pay-button" class="btn btn-primary">Bayar Sekarang</button>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){
                // redirect atau reload
                window.location = "{{ route('member.orders') }}";
            },
            onPending: function(result){
                alert("Menunggu pembayaran");
            },
            onError: function(result){
                alert("Pembayaran gagal");
            }
        });
    });
</script>
@endsection
