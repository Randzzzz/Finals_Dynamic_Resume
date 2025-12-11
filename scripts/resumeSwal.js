const resumeSwal = Swal.mixin({
  background: "#ffffff",
  color: "#00040F",
  confirmButtonColor: "#00040F",
  cancelButtonColor: "#0D101B",
  customClass: {
    popup: " shadow-lg rounded-3",
    title: "fw-bold",
    confirmButton: "fw-semibold",
  },
});

function showSuccess(message) {
  resumeSwal.fire({
    icon: "success",
    title: "Success",
    text: message,
    timer: 2000,
    showConfirmButton: false,
  });
}

function showError(message) {
  resumeSwal.fire({
    icon: "error",
    title: "Error",
    text: message,
  });
}
