$(function () {
    $("#tablePrestamos").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#tablePrestamos_wrapper .col-md-6:eq(0)');
});

// Cargar datos en modal editar préstamo
$(document).on("click", ".editarPrestamoTabla", function () {
    var id_prestamo = $(this).attr("id_prestamo");
    var datos = new FormData();
    datos.append("id_prestamo", id_prestamo);
    datos.append("operacion", "editar");

    $.ajax({
        url: "ajax/ajaxPrestamos.php",
        method: "POST",
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function (respuesta) {
            if (!respuesta || respuesta === false) {
                Swal.fire("Error", "No se encontró el préstamo.", "error");
                return;
            }

            $("#idPrestamoEditar").val(respuesta.id_prestamo);
            $("#editarPersonaPrestamo").val(respuesta.persona);
            $("#editarDescripcionPrestamo").val(respuesta.descripcion);
            $("#editarMontoPrestamo").val(respuesta.monto);
            $("#editarOrigenPrestamo").val(respuesta.origen || "Cuenta");


            var fecha = (respuesta.fecha_prestamo || "").split(" ")[0].split("T")[0];
            $("#editarFechaPrestamo").val(fecha);
        },

        error: function (xhr, status, error) {
            console.error("Error AJAX:", status, error);
            console.log("Respuesta cruda:", xhr.responseText);
            Swal.fire("Error", "No se pudo cargar el préstamo.", "error");
        }
    });
});

// Eliminar préstamo con confirmación Swal
$(document).on("click", ".eliminarPrestamoTabla", function () {
    var id_prestamo = $(this).attr("id_prestamo");
    var datos = new FormData();
    datos.append("id_prestamo", id_prestamo);
    datos.append("operacion", "eliminar");

    Swal.fire({
        title: "¿Está seguro que desea eliminar esta anotación?",
        text: "No podrá recuperar los datos!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar!",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: "ajax/ajaxPrestamos.php",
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
                            confirmButtonText: "Cerrar"
                        }).then(function (result) {
                            if (result.value) {
                                window.location = "prestamos";
                            }
                        });
                    } else {
                        Swal.fire("Error", "No se pudo eliminar el registro.", "error");
                    }
                },

                error: function (xhr, status, error) {
                    console.error("Error AJAX:", status, error);
                    console.log("Respuesta cruda:", xhr.responseText);
                    Swal.fire("Error", "Error al comunicarse con el servidor.", "error");
                }
            });
        }
    });
});
