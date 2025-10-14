

	<div class="content-wrapper">
		<div class="row gutters">
			<div class="col-xl-12">
				<div class="card">
					<div class="card-body p-0">
						<div class="invoice-container">
							<div class="invoice-header">
								<!-- Row start -->
								<div class="row gutters">
									<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
										<div class="invoice-logo"></div>
									</div>
								
								</div>
								<!-- Row end -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Row start -->
		<div class="row gutters">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<div class="table-container">
					<div class="card-header" >
						<div class="card-title"  style="color:#483622;font-size: 18px; font-weight: 900;"> <i class="icon-gift"></i>&nbsp;FLOATING SETTING</div>
					</div>
				<div class="table-responsive">
					<table  class="table">
						<form method="post" action="<?php echo base_url(); ?>Admin/floatingSetting" >
						    <tbody>
					          <tr>
                                <th>
                                    <div class="custom-control custom-switch form-group" style="margin-left:10px;">
                                        <input type="checkbox" name='flotting_visiblity' <?php if($floating->status == '1') { echo 'checked'; }?> class="custom-control-input" id="flotting_visiblity">
                                        <label class="custom-control-label" for="flotting_visiblity" style=" font-size:15px;font-weight:bold;">Floating Visibility</label>
                                    </div>
                                </th>
                                <th> <div class="form-group"><input type="text" name="flotting_name" value="<?php echo $floating->setting_name; ?>" class="form-control"></div></th>
								<th> <div class="form-group"><input type="text" name="flotting_url" value="<?php echo $floating->setting_value; ?>" class="form-control"></div></th>
								
								<th><input type="submit" value"submit" name="submit" class="btn btn-lg btn-primary"></th>
							</tr>
                            </tbody>
	                    </form>
					</table>
				</div>
				</div>
			</div>
		</div>
		<!-- Row end -->
	</div>
