<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['success'])){ ?>

<script>

Swal.fire({

    toast:true,
    position:'top-end',

    icon:'success',

    title:'<?= $_SESSION['success'] ?>',

    showConfirmButton:false,

    timer:3000,
    timerProgressBar:true,

    background:'#1e293b',
    color:'#fff',

    iconColor:'#22c55e'

});

</script>

<?php unset($_SESSION['success']); } ?>


<?php if(isset($_SESSION['error'])){ ?>

<script>

Swal.fire({

    toast:true,
    position:'top-end',

    icon:'error',

    title:'<?= $_SESSION['error'] ?>',

    showConfirmButton:false,

    timer:3000,
    timerProgressBar:true,

    background:'#1e293b',
    color:'#fff',

    iconColor:'#ef4444'

});

</script>

<?php unset($_SESSION['error']); } ?>