<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.order-card {
  border-radius: 15px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  transition: all 0.2s ease;
  background-color: #fff;
  margin-bottom: 1rem;
}
.order-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.order-img {
  width: 70px;
  height: 70px;
  border-radius: 12px;
  object-fit: cover;
}
.order-info h6 {
  margin: 0;
  font-weight: 600;
}
.order-info small {
  color: #888;
}
.badge-count {
  background-color: #6c757d;
  border-radius: 50%;
  padding: 0.5em 0.7em;
  color: #fff;
  font-weight: 600;
  font-size: 0.9rem;
}
</style>

<div class="container my-3">
  <div class="order-card p-3 d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
      <img src="zobo.jpg" alt="zobo" class="order-img me-3">
      <div class="order-info">
        <h6>zobo</h6>
        <small>₦600</small>
      </div>
    </div>
    <span class="badge-count">9</span>
  </div>
</div>
