<div class="page-titles">
	<ol class="breadcrumb">
		<li>
			<h5 class="bc-title">Dashboard</h5>
		</li>
		<li class="breadcrumb-item"><a href="javascript:void(0)">
				<svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path
						d="M2.125 6.375L8.5 1.41667L14.875 6.375V14.1667C14.875 14.5424 14.7257 14.9027 14.4601 15.1684C14.1944 15.4341 13.8341 15.5833 13.4583 15.5833H3.54167C3.16594 15.5833 2.80561 15.4341 2.53993 15.1684C2.27426 14.9027 2.125 14.5424 2.125 14.1667V6.375Z"
						stroke="#2C2C2C" stroke-linecap="round" stroke-linejoin="round" />
					<path d="M6.375 15.5833V8.5H10.625V15.5833" stroke="#2C2C2C" stroke-linecap="round"
						stroke-linejoin="round" />
				</svg>
				Apps </a>
		</li>
		<li class="breadcrumb-item active"><a href="javascript:void(0)">Customer Profile</a></li>
	</ol>
	<a class="text-primary fs-13" data-bs-toggle="offcanvas" href="#offcanvasExample1" role="button">+ Add Task</a>
</div>
<div class="container-fluid">
	<div class="row">
		<div class="col-xl-3">
			<div class="card h-auto">
				<div class="card-body">
					<div class="c-profile text-center">
						<img src="<?= $this->Url->webroot('/'); ?>images/user1.jpg" class="rounded-circle mb-2" alt="">
						<h4>Thomas Fleming</h4>
					</div>
					<div class="c-details">
						<ul>
							<li>
								<span>Email</span>
								<p>demo123@gmail.com</p>
							</li>
							<li>
								<span>Phone</span>
								<p>+91 12345647890</p>
							</li>
							<li>
								<span>Date of birth</span>
								<p>13 June 1996</p>
							</li>
							<li>
								<span>Position</span>
								<p>Computer Engineer</p>
							</li>
						</ul>
					</div>
					<span class="mt-3 d-block">Social</span>
					<ul class="c-social">
						<li><a href="javascript:void(0);" class="bg-facebook"><i
									class="fa-brands fa-facebook-f"></i></a></li>
						<li><a href="javascript:void(0);" class="bg-whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
						</li>
						<li><a href="javascript:void(0);" class="bg-linkedin"><i
									class="fa-brands fa-linkedin-in"></i></a></li>
						<li><a href="javascript:void(0);" class="bg-skype"><i class="fa-brands fa-skype"></i></a></li>
					</ul>
					<div class="d-flex mt-4 justify-content-end">
						<a href="javascript:void(0)" class="btn btn-danger btn-sm light me-2"><i
								class="fa-solid fa-trash me-1"></i>Delete</a>
						<button type="button" class="modal-btn btn btn-primary btn-sm  ms-2 " data-bs-toggle="modal"
							data-bs-target="#exampleModal3">
							<i class="fa-solid fa-pen-to-square me-1"></i>
							<span>Edit </span>
						</button>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-9">
			<h4 class="heading">Membership</h4>
			<div class="card h-auto">
				<div class="card-body d-flex align-items-center justify-content-between flex-wrap">
					<div class="d-flex align-items-center c-busiess">
						<img src="<?= $this->Url->webroot('/'); ?>images/economics.png" class="avatar" alt="">
						<div>
							<h5 class="mb-0">Business board pro<span
									class="badge badge-danger badge-xs ms-1">Active</span></h5>
							<span>Billing monthly | Next payment on 15/02/2023for$590.40</span>
						</div>
					</div>
					<div>
						<a href="javascript:void(0)" class="btn btn-danger btn-sm me-2">Cancel plan</a>
						<a href="javascript:void(0)" class="btn btn-primary btn-sm ms-2">Update plan</a>
					</div>
				</div>
			</div>
			<div class="card h-auto">
				<div class="card-header py-3">
					<h4 class="heading mb-0">Payment History</h4>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive active-projects style-1">
						<table id="empoloyees-tbl" class="table">
							<thead>
								<tr>
									<th>REFERENCE</th>
									<th>PRODUCT</th>
									<th>STATUS</th>
									<th>DATE</th>
									<th>AMOUNT</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><span>#552145252</span></td>
									<td>
										<span>Zoom video conferencing</span>
									</td>
									<td><span class="badge badge-danger light border-0">Pending</span></td>
									<td>
										<span>12 February 2022</span>
									</td>
									<td>
										<span>$900</span>
									</td>
								</tr>
								<tr>
									<td><span>#5454421</span></td>
									<td>
										<span>Salesforce CRM</span>
									</td>
									<td><span class="badge badge-primary light border-0">Inprogress</span></td>
									<td>
										<span>13 March 2023</span>
									</td>
									<td>
										<span>$500</span>
									</td>
								</tr>
								<tr>
									<td><span>#5857455</span></td>
									<td>
										<span>Slack collaboration platform</span>
									</td>
									<td><span class="badge badge-primary light border-0">Inprogress</span></td>
									<td>
										<span>24 January 2022</span>
									</td>
									<td>
										<span>$800</span>
									</td>
								</tr>
								<tr>
									<td><span>#552145252</span></td>
									<td>
										<span>Google Chrome</span>
									</td>
									<td><span class="badge badge-danger light border-0">Pending</span></td>
									<td>
										<span>12 February 2022</span>
									</td>
									<td>
										<span>$900</span>
									</td>
								</tr>
								<tr>
									<td><span>#5454421</span></td>
									<td>
										<span>Shopify eCommerce</span>
									</td>
									<td><span class="badge badge-success light border-0">Completed</span></td>
									<td>
										<span>13 March 2023</span>
									</td>
									<td>
										<span>$500</span>
									</td>
								</tr>
								<tr>
									<td><span>#5857455</span></td>
									<td>
										<span>Slack collaboration platform</span>
									</td>
									<td><span class="badge badge-primary light border-0">Inprogress</span></td>
									<td>
										<span>24 January 2022</span>
									</td>
									<td>
										<span>$800</span>
									</td>
								</tr>
							</tbody>

						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-9 col-xxl-8">
			<div class="card">
				<div class="card-header border-0">
					<h4 class="heading mb-0">Payment Methods</h4>
				</div>
				<div class="card-body pt-0">
					<div class="row">
						<div class="col-xl-4 col-lg-4">
							<img src="<?= $this->Url->webroot('/'); ?>images/credit.png" alt="" class="w-100">
						</div>
						<div class="col-xl-8 col-lg-8">
							<div class="row">
								<div class="col-xl-6 col-lg-6">
									<div class="c-card-details">
										<ul>
											<li>
												<h6 class="me-1 mb-0">Name:</h6>
												<span class="fs-13">Henry Saiplay</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Number:</h6>
												<span class="fs-13">1234 5678 9101 1213</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Expires:</h6>
												<span class="fs-13">11/2023</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Type:</h6>
												<span class="fs-13">Master Card</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Issuer:</h6>
												<span class="fs-13">IDBF</span>
											</li>
											<li>
												<h6 class="mb-0 me-1">Id:</h6>
												<span class="fs-13">1-85222gfgvv52</span>
											</li>
										</ul>
									</div>
								</div>
								<div class="col-xl-6 col-lg-6">
									<div class="c-card-details">
										<ul>
											<li>
												<h6 class="me-1 mb-0">Billing address:</h6>
												<span class="fs-13">USA </span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Phone:</h6>
												<span class="fs-13">+01 123 456 789 0</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Email:</h6>
												<span class="fs-13">demo@gmail.com</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">Origin:</h6>
												<span class="fs-13">Uk</span>
											</li>
											<li>
												<h6 class="me-1 mb-0">CVC check:</h6>
												<span class="fs-13">Done</span>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-xl-3 col-xxl-4">
			<div class="card">
				<div class="card-header border-0">
					<h4 class="heading mb-0">Premium user</h4>
				</div>
				<div class="card-body pt-0">
					<div class="c-work">
						<div class="c-task bg-primary">
							<p>Earnings<i class="fa-solid fa-arrow-down ms-2"></i></p>
							<span>$50,585</span>
						</div>
						<div class="c-task bg-success">
							<p>Project <i class="fa-solid fa-arrow-up ms-2"></i></p>
							<span>415</span>
						</div>
						<div class="c-task bg-secondary">
							<p>Hours <i class="fa-solid fa-arrow-up ms-2"></i></p>
							<span>200</span>
						</div>
					</div>
					<ul class="c-primium">
						<li>
							<h6>Account ID:</h6>
							<span class="fs-13">#5-658A555c</span>
						</li>
						<li>
							<h6>Billing Email:</h6>
							<span class="fs-13">demo@gmail.com</span>
						</li>
						<li>
							<h6>Billing Address:</h6>
							<span class="fs-13">Po.123 USA</span>
						</li>
						<li>
							<h6>Language:</h6>
							<span class="fs-13">English</span>
						</li>
						<li>
							<h6>Tax ID:</h6>
							<span class="fs-13">W3-52325</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>

</div>
<div class="offcanvas offcanvas-end customeoff" tabindex="-1" id="offcanvasExample1">
	<div class="offcanvas-header">
		<h5 class="modal-title" id="#gridSystemModal1">Add New Task</h5>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
			<i class="fa-solid fa-xmark"></i>
		</button>
	</div>
	<div class="offcanvas-body">
		<div class="container-fluid">
			<form>
				<div class="row">
					<div class="col-xl-6 mb-3">
						<label for="exampleFormControlInputfirst" class="form-label">Title<span
								class="text-danger">*</span></label>
						<input type="text" class="form-control" id="exampleFormControlInputfirst" placeholder="Title">
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Project<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">Project</option>
							<option value="html">Salesmate</option>
							<option value="css">ActiveCampaign</option>
							<option value="javascript">Insightly</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label for="exampleFormControlInputthree" class="form-label">Start Date<span
								class="text-danger">*</span></label>
						<input type="date" class="form-control" id="exampleFormControlInputthree">
					</div>
					<div class="col-xl-6 mb-3">
						<label for="exampleFormControlInputfour" class="form-label">End Date<span
								class="text-danger">*</span></label>
						<input type="date" class="form-control" id="exampleFormControlInputfour">
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Estimated Hour<span class="text-danger">*</span></label>
						<div class="input-group">
							<input type="text" class="form-control" value="09:30"><span class="input-group-text"><i
									class="fas fa-clock"></i></span>
						</div>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Status<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">Status</option>
							<option value="html">In Progess</option>
							<option value="css">Pending</option>
							<option value="javascript">Completed</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">priority<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">priority</option>
							<option value="html">Hight</option>
							<option value="css">Medium</option>
							<option value="javascript">Low</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Category<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">Category</option>
							<option value="html">Designing</option>
							<option value="css">Development</option>
							<option value="javascript">react developer</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Permission<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">Permission</option>
							<option value="html">Public</option>
							<option value="css">Private</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Deadline add<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">Deadline</option>
							<option value="html">Yes</option>
							<option value="css">No</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Assigned to<span class="text-danger">*</span></label>
						<select class="default-select style-1 form-control">
							<option data-display="Select">Assigned</option>
							<option value="html">Bernard</option>
							<option value="css">Sergey Brin</option>
							<option value="javascript"> Larry Ellison</option>
						</select>
					</div>
					<div class="col-xl-6 mb-3">
						<label class="form-label">Responsible Person<span class="text-danger">*</span></label>
						<input name='tagify' class="form-control py-0 ps-0" value='James, Harry'>

					</div>
					<div class="col-xl-12 mb-3">
						<label class="form-label">Description<span class="text-danger">*</span></label>
						<textarea rows="3" class="form-control"></textarea>
					</div>
					<div class="col-xl-12 mb-3">
						<label class="form-label">Summary<span class="text-danger">*</span></label>
						<textarea rows="3" class="form-control"></textarea>
					</div>

				</div>
				<div>
					<button class="btn btn-danger light me-1">Cancel</button>
					<button class="btn btn-primary me-1">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>
<div class="modal fade" id="exampleModal3" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header ">
				<h5 class="modal-title">Edit Your Profile</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<label class="form-label">Email</label>
				<input type="email" class="form-control mb-3" placeholder="hello@gmail.com" id="exampleInputEmail7">
				<label class="form-label">Phone</label>
				<input type="number" class="form-control mb-3" id="exampleInputEmail88" placeholder="number">
				<label class="form-label">Date Of Birth</label>
				<input type="date" class="form-control mb-3" id="exampleInputEmail8">
				<label class="form-label">Position</label>
				<input type="text" class="form-control mb-3" placeholder="Computer Engineer" id="exampleInputEmail9">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger light btn-sm" data-bs-dismiss="modal">Close</button>
				<button type="button" class="btn btn-primary btn-sm">Save changes</button>
			</div>
		</div>
	</div>
</div>