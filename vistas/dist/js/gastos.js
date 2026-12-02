$(function () {
    $("#tableGastos").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tableGastos_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });
});


$(".editarGastoTabla").click(function () {
    var id_gasto = $(this).attr("id_gasto");
    var datos = new FormData();
    datos.append("id_gasto", id_gasto);
    datos.append("operacion", "editar");

    $.ajax({
        url: "ajax/ajaxGastos.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function (respuesta) {
            console.log("Respuesta editar:", respuesta);

            if (!respuesta || respuesta === false) {
                Swal.fire("Error", "No se encontró el gasto.", "error");
                return;
            }

            $("#id_gasto").val(respuesta.id_gasto);
            $("#editarDescripcion").val(respuesta.descripcion);
            $("#editarCategoria").val(respuesta.categoria);
            $("#editarMonto").val(respuesta.monto);

            // ✅ Fecha: solo YYYY-MM-DD para input type="date"
            var fecha = (respuesta.fecha || "").split(" ")[0].split("T")[0];
            $("#editarFecha").val(fecha);
        },

        error: function (xhr, status, error) {
            console.error("Error AJAX:", status, error);
            console.log("Respuesta cruda:", xhr.responseText);
            Swal.fire("Error", "No se pudo cargar el gasto.", "error");
        }
    });
});

//funcion para eliminar un gasto
$(".eliminarGastoTabla").click(function () {

    var id_gasto = $(this).attr("id_gasto");

    var datos = new FormData();
    datos.append("id_gasto", id_gasto);
    datos.append("operacion", "eliminar");

    Swal.fire({
        title: "Está seguro que desea eliminar los datos del gasto?",
        text: "No podrá recuperar los datos!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar!",
        cancelButtonText: "Cancelar",
    }).then((result) => {

        if (result.value) {

            $.ajax({
                url: "ajax/ajaxGastos.php",
                method: "POST",
                data: datos,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",

                success: function (respuesta) {

                    if (respuesta == 1) {

                        Swal.fire({
                            icon: "success",
                            title: "Eliminado",
                            text: "Datos eliminados con éxito!",
                            showConfirmButton: true,
                            confirmButtonText: "Cerrar",
                        }).then(function (result) {

                            if (result.value) {
                                window.location = "gastos";
                            }

                        });

                    } else {

                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "No se pudo eliminar los datos!",
                        });

                    }

                },

            });

        }

    });

});


