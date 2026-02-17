<div class="col-md-6">
	<div class="error-page">
		<div class="error-inner text-center">
			<div class="dz-error" data-text="404">404</div>
			<h4 class="error-head"><i class="fa fa-exclamation-triangle text-warning"></i> The page you were looking for
				is not found!</h4>

			<div>
				<a href="<?= $this->Url->build( ['controller' => 'W3crmAdmin','action' => 'index'] ); ?>" class="btn btn-secondary">BACK TO HOMEPAGE</a>
			</div>
		</div>
	</div>
</div>