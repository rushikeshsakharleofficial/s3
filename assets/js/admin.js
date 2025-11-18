(function($){
    $(function(){
        $('#s3mu-test').on('click', function(e){
            e.preventDefault();
            $('#s3mu-test-result').text('Checking...');
            $.post(S3MU.ajax_url, { action: 's3mu_check_connection', nonce: S3MU.nonce }, function(resp){
                if (resp && resp.success) {
                    $('#s3mu-test-result').text('Connection OK');
                } else {
                    var txt = 'Failed';
                    if (resp && resp.data) txt += ': ' + resp.data;
                    $('#s3mu-test-result').text(txt);
                }
            });
        });
    });
})(jQuery);
