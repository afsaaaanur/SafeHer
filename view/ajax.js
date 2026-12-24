
document.addEventListener("DOMContentLoaded", function() {


    // HELP SEEKER: SUBMIT ASSISTANCE REQUEST

    var helpForm = document.getElementById("helpForm");

    if (helpForm) {

        helpForm.addEventListener("submit", function(event) {

            event.preventDefault();

            var form = this;
            var formData = new FormData(form);

            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    var response = JSON.parse(this.responseText);

                    document.getElementById("responseMessage").innerHTML =
                        response.message;

                    if (response.status == "success") {
                        form.reset();
                    }
                }
            };

            xhttp.open("POST", form.action, true);
            xhttp.send(formData);

        });

    }


    // RESPONDER AND LEGAL ADVISOR: ACCEPT REQUEST

    var acceptForms = document.getElementsByClassName("acceptForm");

    for (var i = 0; i < acceptForms.length; i++) {

        acceptForms[i].addEventListener("submit", function(event) {

            event.preventDefault();

            if (!confirm("Are you sure you want to accept this request?")) {
                return;
            }

            var form = this;
            var formData = new FormData(form);

            formData.append("ajax", "1");

            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    var response = JSON.parse(this.responseText);

                    form.nextElementSibling.innerHTML = response.message;

                    if (response.status == "success") {
                        location.reload();
                    }
                }
            };

            xhttp.open("POST", form.action, true);
            xhttp.send(formData);

        });

    }


    // RESPONDER AND LEGAL ADVISOR: UPDATE REQUEST STATUS

    var updateForms = document.getElementsByClassName("updateForm");

    for (var i = 0; i < updateForms.length; i++) {

        updateForms[i].addEventListener("submit", function(event) {

            event.preventDefault();

            if (!confirm("Are you sure you want to update this request status?")) {
                return;
            }

            var form = this;
            var formData = new FormData(form);

            formData.append("ajax", "1");

            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {

                    var response = JSON.parse(this.responseText);

                    form.nextElementSibling.innerHTML = response.message;

                    if (response.status == "success") {
                        location.reload();
                    }
                }
            };

            xhttp.open("POST", form.action, true);
            xhttp.send(formData);

        });

    }

});
