	// Remove from Cart AJAX
	document.querySelectorAll('.remove-cart-item-btn').forEach(function(btn) {
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			const productId = btn.dataset.productId;
			fetch(`/cart/remove/${productId}`, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
					'Accept': 'application/json',
				},
			})
			.then(res => res.json())
			.then(data => {
				if(data.success) {
					location.reload();
				}
			});
		});
	});

	// Remove from Wishlist AJAX
	document.querySelectorAll('.remove-wishlist-item-btn').forEach(function(btn) {
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			const productId = btn.dataset.productId;
			fetch(`/wishlist/remove/${productId}`, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
					'Accept': 'application/json',
				},
			})
			.then(res => res.json())
			.then(data => {
				if(data.success) {
					location.reload();
				}
			});
		});
	});
document.addEventListener('DOMContentLoaded', function () {
	// Add to Cart AJAX
	document.querySelectorAll('.add-to-cart-btn').forEach(function(btn) {
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			const productId = btn.dataset.productId;
			fetch(`/cart/add/${productId}`, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
					'Accept': 'application/json',
				},
			})
			.then(res => res.json())
			.then(data => {
				if(data.success) {
					alert('Added to cart!');
				}
			});
		});
	});

	// Add to Wishlist AJAX
	document.querySelectorAll('.add-to-wishlist-btn').forEach(function(btn) {
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			const productId = btn.dataset.productId;
			fetch(`/wishlist/add/${productId}`, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
					'Accept': 'application/json',
				},
			})
			.then(res => res.json())
			.then(data => {
				if(data.success) {
					alert('Added to wishlist!');
				}
			});
		});
	});
});
