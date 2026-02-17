<div class="col-md-6">
	<div class="error-page">
		<div class="error-inner text-center">
			<div class="dz-error" data-text="500">500</div>
			<h4 class="text-nowrap error-head"><i class="fa fa-times-circle text-danger"></i> Internal Server Error</h4>
			<p class="error-head">You do not have permission to view this resource</p>
			<div>
				<a href="<?= $this->Url->build( ['controller' => 'W3crmAdmin','action' => 'index'] ); ?>" class="btn btn-secondary">BACK TO HOMEPAGE</a>
			</div>
		</div>
	</div>
</div>