<div class="content-wrapper" style="min-height: 348px;">  
    <section class="content-header">
        <h1>
            <i class="fa fa-ioxhost"></i> <?php echo $this->lang->line('front_office'); ?></h1>
    </section>
    <section class="content">
        <div class="row">
            
                <div class="col-md-4">
                    <!-- Horizontal Form -->
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title"><?php echo $this->lang->line('add'); ?> Gate Pass</h3>
                        </div><!-- /.box-header -->
                        <form id="form1" action="<?php echo site_url('admin/Gatepass') ?>"   method="post" accept-charset="utf-8" enctype="multipart/form-data" >
                            <div class="box-body">                        
                                <?php echo $this->session->flashdata('msg') ?>
                                <div class="form-group">
                                    <label for="pwd">Type</label>  <small class="req"> *</small>  
                                    <select class="form-control" name="type" id="type">
                                        <option value="">Select</option>
                                        <option value="student">Student</option>
                                        <option value="staff">Staff</option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('type'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1"><?php echo $this->lang->line('staff'); ?>/<?php echo $this->lang->line('student'); ?></label>
                                    
                                    <select id="student_staff_id" name="student_staff_id" class="form-control" >
                                        <option value="">Please Select </option>
                                
                                    </select>
                               
                                    
                                    <span class="text-danger"><?php echo form_error('student_staff_id'); ?></span>
                                </div>
                                
                                <div class="form-group">
                                    <label for="pwd">Start <?php echo $this->lang->line('date'); ?></label>
                                    <input id="date" name="start_date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="readonly" />
                                    <span class="text-danger"><?php echo form_error('date'); ?></span>
                                </div>
                                <div class="form-group">
                                    <label for="pwd">End <?php echo $this->lang->line('date'); ?></label>
                                    <input id="date" name="end_date" placeholder="" type="text" class="form-control date"  value="<?php echo set_value('date', date($this->customlib->getSchoolDateFormat())); ?>" readonly="readonly" />
                                    <span class="text-danger"><?php echo form_error('date'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="pwd">IN <?php echo $this->lang->line('time'); ?></label>
                                    <input id="date" name="in_time" placeholder="" type="time" class="form-control "   />
                                    <span class="text-danger"><?php echo form_error('in_time'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="pwd">OUT <?php echo $this->lang->line('time'); ?></label>
                                    <input id="date" name="out_time" placeholder="" type="time" class="form-control "   />
                                    <span class="text-danger"><?php echo form_error('out_time'); ?></span>
                                </div>

                                <div class="form-group">
                                    <label for="email"><?php echo $this->lang->line('note'); ?></label> 
                                    <textarea class="form-control" id="description"  name="note" rows="3"></textarea>
                                </div>

                            </div>
                               
                            <div class="box-footer">
                                <button type="submit" class="btn btn-info pull-right"><?php echo $this->lang->line('save'); ?></button>
                            </div>
                        </form>
                    </div>
                </div><!--/.col (right) -->
                <!-- left column -->
            
            <div class="col-md-8">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header ptbnull">
                        <h3 class="box-title titlefix">Gate Pass <?php echo $this->lang->line('list'); ?></h3>
                        <div class="box-tools pull-right">
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="download_label">Gate Pass <?php echo $this->lang->line('list'); ?></div>
                        <div class="mailbox-messages table-responsive">
                            <table class="table table-hover table-striped table-bordered example">
                                <thead>
                                    <tr>                                    
                                        <th><?php echo $this->lang->line('student'); ?></th>
                                        <th><?php echo $this->lang->line('staff'); ?></th>
                                        <th><?php echo $this->lang->line('start'); ?> <?php echo $this->lang->line('date'); ?></th>
                                        <th><?php echo $this->lang->line('end'); ?> <?php echo $this->lang->line('date'); ?></th>
                                        <th>In <?php echo $this->lang->line('time'); ?></th>
                                        <th>Out <?php echo $this->lang->line('time'); ?></th>
                                        <th><?php echo $this->lang->line('note'); ?></th>
                                        <th class="text-right"><?php echo $this->lang->line('action'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (empty($DispatchList)) {
                                        ?>
                                        <?php
                                    } else {
                                        foreach ($DispatchList as $key => $value) {
                                          
                                            ?>
                                            <tr>

                                                <td class="mailbox-name"><?php echo $value->student_firstname . ' ' . $value->student_middlename .' '. $value->student_lastname; ?></td>
                                                <td class="mailbox-name"><?php echo $value->staff_name . ' ' . $value->staff_surname; ?></td>
                                                
                                                <td class="mailbox-name"> <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->start_date)); ?></td>
                                                <td class="mailbox-name"> <?php echo date($this->customlib->getSchoolDateFormat(), $this->customlib->dateyyyymmddTodateformat($value->end_date)); ?></td>
                                                <td class="mailbox-name"> <?php echo $value->in_time; ?></td>
                                                <td class="mailbox-name"> <?php echo $value->out_time; ?></td>

                                                <td class="mailbox-name"> <?php echo $value->note; ?></td>

                                                <td class="mailbox-date pull-right no-print">
                                                
                                                    <a data-placement="left" href="#" class="btn btn-default btn-xs print_btn" data-id="<?=$value->id?>" data-toggle="tooltip" title="<?php echo $this->lang->line('print'); ?>">
                                                        <i class="fa fa-print"></i>
                                                    </a>
                                                    <a data-placement="left" href="<?php echo base_url(); ?>admin/Gatepass/edit/<?php echo $value->id ?>" class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('edit'); ?>">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    
                                                    <a data-placement="left" href="<?php echo base_url(); ?>admin/Gatepass/delete/<?php echo $value->id ?>"class="btn btn-default btn-xs"  data-toggle="tooltip" title="<?php echo $this->lang->line('delete'); ?>" onclick="return confirm('<?php echo $this->lang->line('delete_confirm') ?>');">
                                                        <i class="fa fa-remove"></i>
                                                    </a>
                                                
                                            </td>
                                                

                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table><!-- /.table -->
                        </div><!-- /.mail-box-messages -->
                    </div><!-- /.box-body -->
                </div>
            </div><!--/.col (left) -->

            <!-- right column -->
        </div>
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->
<!-- new END -->
<div id="receviedetails" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog2 modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo $this->lang->line('details'); ?></h4>
            </div>
            <div class="modal-body" id="getdetails">
            </div>
        </div>
    </div>
</div>



<!-- Modal -->
<div class="modal fade" id="gatePassModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Gate Pass</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="divPrint">
                    
                    <div class="main-card">
                        
                        <style type="text/css">
                            @media print {
                                .hide-p {
                                    display: none;
                                }
                            }

                            .main-card {
                                width: 100%;
                                height: auto;
                                border: 2px solid #281e5d;
                                border-radius: 4px;
                                margin: 0;
                                padding: 0;
                                overflow: hidden;
                                box-sizing: border-box; /* Ensure padding and borders are included in width/height */
                                position: relative;
                                z-index: 1;
                            }

                            .pass-body {
                                display: flex;
                                flex-wrap: wrap;
                                padding: 5px;
                                box-sizing: border-box;
                            }

                            .crd-footer {
                                background-image: linear-gradient(88deg, #281e5dd1, #281e5d);
                                display: flex;
                                align-items: center;
                                height: 35px;
                                padding: 5px;
                                width: 100%;
                                position: relative;
                            }

                            .logo-div img {
                                height: 50px;
                                width: auto;
                                object-fit: contain;
                            }

                            .student-dt td {
                                font-size: 12px;
                                font-weight: 600;
                                padding: 5px;
                                text-align: left;
                                box-sizing: border-box;
                                white-space: nowrap;
                                overflow: hidden;
                                text-overflow: ellipsis;
                            }

                            .pass-header {
                                display: flex;
                                background-image: linear-gradient(88deg, #281e5dd1, #281e5d);
                                align-items: center;
                                padding: 10px;
                                box-sizing: border-box;
                            }

                            .school-name h1 {
                                font-size: 12px;
                                margin: 0;
                                color: #fff;
                                text-transform: uppercase;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                            }

                            .school-name p {
                                font-size: 10px;
                                margin: 0;
                                color: #fff;
                                font-weight: 700;
                                letter-spacing: 0.2px;
                            }

                            .logo-div {
                                width: 26%;
                                padding: 5px;
                                position: relative;
                            }

                            .school-name {
                                width: 74%;
                                text-align: center;
                                padding: 10px 0;
                            }

                            .logo-div:after,
                            .logo-div:before {
                                display: none; /* Removed unnecessary elements that might cause overlap */
                            }

                            .pofile-div img {
                                width: 100px;
                                height: 104px;
                                object-fit: cover;
                                border-radius: 7px;
                                border: 2px solid #281e5d;
                            }

                            .crd-footer .address {
                                width: 60%;
                            }

                            .address span {
                                font-size: 10px;
                                color: #fff;
                                font-weight: 600;
                                line-height: 13px;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                white-space: nowrap;
                            }

                            .low-line {
                                width: 40%;
                                position: relative;
                            }

                            .low-line:after,
                            .low-line2:after {
                                display: none; /* Removed pseudo-elements that might cause overlap */
                            }

                            .sing {
                                font-size: 9px;
                                font-weight: 500;
                                text-align: center;
                            }

                            .sing img {
                                width: auto;
                                height: 18px;
                            }

                            .pass-body,
                            .pass-header,
                            .crd-footer {
                                box-sizing: border-box;
                            }

                        </style>

                                                <div class="pass-header">
                            <div class="logo-div">
                                <img src="<?php echo base_url(); ?>uploads/school_content/admin_logo/<?php $this->setting_model->getAdminlogo();?>" width="100">
                            </div>
                            <div class="school-name">
                                <h1 id="schl_name"><?php echo $this->customlib->getAppName() ?></h1>
                                <p>( Gate Pass #<span id="gatepass_id">2</span> )</p>
                            </div>
                        </div>

                        <div class="pass-body">
                            <div class="student-dt">
                                <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td width="42%" id="lable_name">Student Name</td>
                                            <td width="4%">:</td>
                                            <td style="text-align: left !important;" width="57%" id="pass_student_name">Karan Aswani ( 4th - A )</td> 
                                        </tr>
                                        <tr>
                                            <td>Start Date </td>
                                            <td>:</td>
                                            <td style="text-align: left !important;" id="pass_start_date">17-06-2023</td>
                                        </tr>

                                        <tr>
                                            <td>End Date </td>
                                            <td>:</td>
                                            <td style="text-align: left !important;" id="pass_end_date">17-06-2023</td>
                                        </tr>

                                        <tr>
                                            <td>In Time </td>
                                            <td>:</td>
                                            <td style="text-align: left !important;" id="pass_intime">12:00:00</td>
                                        </tr>
                                        <tr>
                                            <td>Out Time</td>
                                            <td>:</td>
                                            <td style="text-align: left !important;" id="pass_outtime">04:00:00</td>
                                        </tr>

                                        <tr>
                                            <td colspan="3">Note : <span id="pass_note">sdfaf</span> </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>              
                        </div>
                        <div class="crd-footer">
                            <div class="address"><span id="schl_address"><?php echo $this->customlib->getAppName() ?></span></div>
                            <div class="low-line"><div class="low-line2"></div></div>
                            <div class="sing">

                                <span>Authorization Sign</span>
                            </div>
                        </div>
                    </div>
                </div>
      </div>
      <div class="modal-footer">
        
        <button type="button" class="btn btn-primary" onclick="printDiv()">Print</button>
      </div>
    </div>
  </div>
</div>
</div><!-- /.content-wrapper -->
<script type="text/javascript">
    function getRecord(id) {       
        $.ajax({
            url: '<?php echo base_url(); ?>admin/dispatch/details/' + id + '/dispatch',
            success: function (result) {                
                $('#getdetails').html(result);
            }
        });
    }

    $(document).ready(function() {
    $('#student_staff_id').select2({
        
        allowClear: true,
        closeOnSelect: false
    });
});
</script>

<script type="text/javascript">
    $(document).ready(function() {
        // Listen for changes in the "Type" dropdown
        $('#type').change(function() {
            var type = $(this).val(); // Get the selected value

            // Clear the previous options
            $('#student_staff_id').empty();

            // Send an AJAX request to get data based on the selected type
            $.ajax({
                url: '<?php echo site_url("admin/Gatepass/getStaffOrStudents"); ?>',
                type: 'POST',
                data: {type: type},
                dataType: 'json',
                success: function(response) {
                    if(response.length > 0) {
                        $('#student_staff_id').append('<option value="">Please Select</option>');
                        $.each(response, function(index, item) {
                            // If it's a student, append firstname, middlename, and lastname
                            if (type == 'student') {
                                $('#student_staff_id').append('<option value="' + item.id + '">' + item.firstname + ' ' + (item.middlename ? item.middlename + ' ' : '') + item.lastname +  '('+ item.class + '-'+ item.section + ')'+'</option>');
                            } else {
                                // For staff, assuming 'name' and 'surname' as fields
                                $('#student_staff_id').append('<option value="' + item.id + '">' + item.name + ' ' + item.surname + '('+ item.user_type + ')'+ '</option>');
                            }
                        });
                    } else {
                        $('#student_staff_id').append('<option value="">No data available</option>');
                    }
                }
            });
        });
    });

    $(document).on('click', '.print_btn', function () {
    var id = $(this).attr('data-id');

    $.ajax({
        url: '<?php echo site_url("admin/Gatepass/getPassDetails"); ?>',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function (response) {
            var gatepass = response.gatepass;

            // Function to format date as Y-m-d
            function formatDate(dateString) {
                var date = new Date(dateString);
                var year = date.getFullYear();
                var month = ('0' + (date.getMonth() + 1)).slice(-2); // Add leading zero
                var day = ('0' + date.getDate()).slice(-2); // Add leading zero
                return day + '-' + month + '-' + year;
            }

            // Format the start and end dates
            var formattedStartDate = formatDate(gatepass.start_date);
            var formattedEndDate = formatDate(gatepass.end_date);

            // Set the formatted dates in the modal
            $('#pass_start_date').html(formattedStartDate);
            $('#pass_end_date').html(formattedEndDate);
            $('#pass_intime').html(gatepass.in_time);
            $('#pass_outtime').html(gatepass.out_time);
            $('#pass_note').html(gatepass.note);



            // Handle student or staff name display (same as before)
            if (gatepass.type === 'student') {
                $('#pass_student_name').html(gatepass.student_firstname + ' ' + (gatepass.student_middlename ? gatepass.student_middlename + ' ' : '') + gatepass.student_lastname+'( '+gatepass.student_class+'-'+gatepass.student_section+')');
            } else if (gatepass.type === 'staff') {
                var staffname = gatepass.staff_name + ' ' + gatepass.staff_surname+'( '+gatepass.staff_role+')';
                $('#pass_student_name').html(staffname);
                $('#lable_name').html('Staff Name')
            } else {
                $('#pass_student_name').html('No data available');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error: " + error);
        }
    });

    $('#gatePassModal').modal('show');
});



</script>


<script>
function printDiv() {
    var divContents = $("#divPrint").html();
    var printWindow = window.open('', '', 'height=500,width=800');
    printWindow.document.write('<html><head><title>Gate Pass</title>');
    printWindow.document.write('<style>body{ font-family: Arial, sans-serif; }</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(divContents);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}
</script>

