let tabla;

$(document).ready(function () {

    cargarCarreras();

    tabla = $('#tablaProfesores').DataTable({

        processing: true,
        serverSide: true,
        searching: false,
        ordering: true,
        pageLength: 10,

        ajax: {
            url: "api/profesores.php",
            type: "POST",

            data: function (d) {

                d.busqueda = $('#busqueda').val();
                d.carrera = $('#filtro_carrera').val();
                d.curso = $('#filtro_curso').val();

            }
        },

        columns: [
            { data: "codigo_docente" },

            {
                data: null,
                render: function (data) {
                    return '<div class="font-bold text-slate-800">' + data.apellidos + '</div><div class="text-xs text-slate-400 font-semibold">' + data.nombres + '</div>';
                }
            },

            { data: "carreras" },

            { data: "cursos" },

            {
                data: "acciones",
                className: "text-right",
                orderable: false,
                searchable: false
            }
        ]

    });

    $("#btnBuscar").click(function () {

        tabla.ajax.reload();

    });

    $("#filtro_carrera").change(function () {

        cargarCursos($(this).val());

    });



    function cargarCarreras() {

        $.getJSON("api/carreras.php", function (datos) {

            let html = '<option value="">Todas las carreras</option>';

            datos.forEach(c => {

                html += `<option value="${c.id}">
                        ${c.nombre_carrera}
                    </option>`;

            });

            $("#filtro_carrera").html(html);

        });

    }



    function cargarCursos(idCarrera) {

        if (idCarrera == "") {

            $("#filtro_curso").html(
                '<option value="">Todos los cursos</option>'
            );

            return;
        }

        $.getJSON(

            "api/cursos.php?id_carrera=" + idCarrera,

            function (datos) {

                let html = '<option value="">Todos los cursos</option>';

                datos.forEach(c => {

                    html += `<option value="${c.id}">
                            ${c.nombre_curso}
                        </option>`;

                });

                $("#filtro_curso").html(html);

            }

        );

    }
});