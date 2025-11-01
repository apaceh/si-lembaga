jQuery(function () {
  $("body").on("shown.bs.modal", ".modal", function () {
    let modal = $(this);
  });
});


const show_loading = (element, buttonType = "icon") => {
  $(element).addClass("disabled");
  $(element).attr("disabled", true);

  if (buttonType == "full") {
    $(element).html(
      "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span> Loading ..."
    );
  } else {
    $(element).html(
      "<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>"
    );
  }
};

const hide_loading = (element, icon, buttonType = "icon", text = "") => {
  $(element).removeClass("disabled");
  $(element).attr("disabled", false);

  if (buttonType == "full") {
    if (icon != "") {
      $(element).html(`${icon} ${text}`);
    } else {
      $(element).html(`${text}`);
    }
  } else {
    $(element).html(`${icon}`);
  }
};

const clearInput = () => {
  $("form")
    .find(
      "input[type=text], input[type=password], input[type=number], input[type=email], textarea"
    )
    .val("");

  $("form").find(".custom-file-label").val("Pilih Gambar");
};

const check_errors_withStyle = (errors) => {
  for (var k in errors) {
    let split_id = k.split(".");
    let id;
    if (split_id.length > 0) {
      id = `#${split_id[0]}`;
    } else {
      id = `#${k}`;
    }

    $(`small${id}`).html(errors[k]);
    $(`small${id}`).removeClass("d-none");

    $(`input${id}`).addClass("is-invalid");
    $(`textarea${id}`).addClass("is-invalid");
    $(`select${id}`).addClass("is-invalid");
  }
};

const clear_error_withStyle = () => {
  $(`input`).removeClass("is-invalid");
  $(`select`).removeClass("is-invalid");
  $(`textarea`).removeClass("is-invalid");
  $(`small[id]`).addClass("d-none");
  $(`small[id]`).html("");
};

const deleteConfirm = ({ url, table = null, text, token, id }) => {
  Swal.fire({
    title: `Yakin Menghapus ? `,
    text: `${text} akan dihapus`,
    type: "warning",
    showCancelButton: true,
    confirmButtonText: "Hapus",
    cancelButtonText: "Batal",
    confirmButtonColor: "#FF0000",
    reverseButtons: !0,
  }).then(
    function (e) {
      if (e.value === true) {
        $.ajax({
          type: "post",
          url: url,
          data: {
            _token: token,
            id: id,
          },
          dataType: "JSON",
          success: function (results) {
            if (results.status) {
              Swal.fire(
                "Berhasil!",
                results.message,
                "success"
              ).then(function () {
                if (table != null) {
                  table.ajax.reload();
                } else {
                  location.reload();
                }
              });
            } else {
              Swal.fire("Error!", results.message, "error");
            }
          },
        });
      } else {
        e.dismiss;
      }
    },
    function (dismiss) {
      return false;
    }
  );
};

const loadModal = ({
  element,
  title,
  url,
  data = {},
  btnSize = "",
  btnText = "",
  btnIcon = "",
  modalSize = "modal-md",
}) => {
  show_loading(element, `${btnSize}`);

  $.ajax({
    type: "get",
    url: `${url}`,
    data: data,
    success: function (data) {
      hide_loading(element, `${btnIcon}`, `${btnSize}`, `${btnText}`);

      $("#modalDialogLabel").html(`${title}`);
      $("#modalDialogSize").addClass(`${modalSize}`);
      $("#modalDialogData").html(data);

      // agar modal tidak tertutup saat di klik diluar modal
      $("#modalDialog").modal({
        backdrop: "static",
      });
      $("#modalDialog").modal("show");

      if (typeof tinymce !== "undefined") {
        initTinyFull();
        initTinyMinimal();
      }
    },
  });
};

const ajaxPost = ({ url, form, table = null, isClose = true, isReload = false, btnId = '#btnSaveModal' }) => {

  let text_button = $(btnId).html();
  show_loading(btnId, "full");

  $.ajax({
    url: url,
    method: "POST",
    data: form,
    dataType: 'JSON',
    contentType: false,
    cache: false,
    processData: false,
    success: (data) => {
      hide_loading(btnId, '', 'full', text_button);

      if (data.status) {
        if (isClose)
          $('#modalDialog').modal("hide");

        Swal.fire("Berhasil!", data.message, "success").then(() => {
          clearInput();
          if (table != null) {
            table.ajax.reload();
          }

          if (isReload) {
            location.reload(true);
          }
        });
      } else {
        Swal.fire("Peringatan!", data.message, "error");
      }
    },
    error: (xhr, ajaxOptions, thrownError) => {
      hide_loading(btnId, '', 'full', text_button);
      check_errors_withStyle(xhr.responseJSON.errors);
    }
  });
}

const loadDataTable = ({ table, url, data, columns, buttons = [], columnDefs = false, pageLength = 10 }) => {
  return $(`${table}`).DataTable({
    lengthMenu: [10, 25, 50, 100],
    pageLength: pageLength,
    processing: true,
    serverSide: true,
    rowId: "id",
    ajax: {
      url: url,
      type: "POST",
      data: data,
    },
    columns: columns,
    dom: '<"d-flex justify-content-between align-items-center header-actions mx-1 row mt-75"' +
      '<"col-lg-12 col-xl-6" l>' +
      '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1"<"mr-1"f>B>>' +
      '>t' +
      '<"d-flex justify-content-between mx-2 row mb-1"' +
      '<"col-sm-12 col-md-6"i>' +
      '<"col-sm-12 col-md-6"p>' +
      '>',
    buttons: buttons,
    columnDefs: columnDefs ? [
      {
        targets: -1,
        title: 'Aksi',
        orderable: false,
        render: function (data, type, full, meta) {
          let $html = data;

          return $html;
        }
      }
    ] : [],
    language: {
      sLengthMenu: 'Show _MENU_',
      search: 'Search',
      searchPlaceholder: 'Search..',
      paginate: {
        previous: '<i class="fas fa-chevron-left"></i>',
        next: '<i class="fas fa-chevron-right"></i>',
      }
    },
  });
};