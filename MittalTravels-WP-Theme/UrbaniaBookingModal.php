<div class="modal" id="UrbaniaBookingModal" tabindex="-1" aria-labelledby="UrbaniaBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered urbania-modal-dialog">
        <div class="urbania-modal-inner">

            <div class="urbania-modal-header">
                <h4 class="urbania-modal-title">Book Your Ride</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="urbania-modal-body">
                <form id="urbania-booking-form-modal" method="post" novalidate>

                    <?php wp_nonce_field( 'submit_booking', 'booking_nonce' ); ?>
                    <input type="hidden" name="action" value="submit_booking">

                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <div class="urbania-form-group">
                                <span class="urbania-form-icon"><i class="bi bi-person-fill"></i></span>
                                <input type="text" name="name" class="urbania-form-control" placeholder="Name" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="urbania-form-group">
                                <span class="urbania-form-icon"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" name="email" class="urbania-form-control" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="urbania-form-group">
                                <span class="urbania-form-icon"><i class="bi bi-telephone-fill"></i></span>
                                <input type="tel" name="phone" class="urbania-form-control" placeholder="Mobile" maxlength="10" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="urbania-form-group">
                                <span class="urbania-form-icon"><i class="bi bi-geo-alt-fill"></i></span>
                                <input type="text" name="location" class="urbania-form-control" placeholder="Location" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="urbania-form-group">
                                <span class="urbania-form-icon"><i class="bi bi-calendar-event"></i></span>
                                <input type="text" name="date" class="urbania-form-control" placeholder="dd-mm-yyyy" onfocus="this.type='date'" onblur="this.type='text'" required>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-6 d-flex align-items-end">
                            <button type="submit" id="urbania-modal-submit-btn" class="urbania-btn-submit w-100">
                                Confirm Booking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Modal Container Width */
.urbania-modal-dialog {
    max-width: 1100px !important;
    width: 95% !important;
}

/* ✅ ADDED: pointer-events: auto to ensure clicks inside don't close it */
.urbania-modal-inner {
    background: #fff;
    border-radius: 14px;
    padding: 30px 24px;
    box-shadow: 0 10px 32px rgba(60, 80, 120, 0.13);
    position: relative;
    z-index: 1055;
    pointer-events: auto; 
}

.urbania-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.urbania-modal-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #181d31;
}
.urbania-form-group { position: relative; }
.urbania-form-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: #888; font-size: 18px; z-index: 1; pointer-events: none;
}
.urbania-form-control {
    width: 100%; padding: 14px 14px 14px 42px; border: 1px solid #ddd;
    border-radius: 6px; position: relative; z-index: 2;
}
.urbania-form-control:focus {
    border-color: #FF5722; box-shadow: 0 0 5px rgba(255, 87, 34, 0.4);
}
.urbania-btn-submit {
    background: #FF5722; color: #fff; padding: 16px; font-size: 1.1rem;
    font-weight: 700; border: none; border-radius: 6px; cursor: pointer;
    transition: background 0.2s ease;
}
.urbania-btn-submit:hover { background: #E64A19; }
.modal-backdrop { z-index: 1040 !important; }
</style>