<div class="col bg-light">
        <!-- Mobile Header with Burger -->
        <div id="myBurger" class="p-3 d-lg-none text-white bg-dark">
          <div class="row">
            <a href="#" class="text-white text-decoration-none" data-bs-toggle="offcanvas" data-bs-target="#mySidebar">
              <i class="bi bi-list"></i><h5 class="ms-3 d-inline">My Company</h5>
            </a>
          </div>
        </div>
         
        
         
        </div>
      </div>
 
    </div>
  </div>
</body>
</html>

<!-- JavaScript for Bootstrap Validation -->
<script>
    (function () {
        'use strict';
 
        // Get all forms with Bootstrap validation
        const forms = document.querySelectorAll('.needs-validation');
 
        // Apply validation to each form
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
 
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
 
                form.classList.add('was-validated');
 
            }, false);
        });
 
    })();
</script>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>