<!DOCTYPE html> 
 <html lang="en"> 
 <head> 
   <title>Edit</title> 
   <meta charset="utf-8"> 
   <meta name="viewport" content="width=device-width, initial-scale=1"> 
   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> 
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script> 
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> 
 </head> 
 <body> 
 <div class="container"> 
   <h2>Update</h2> 
   <form role="form" method="post" action="<?= base_url('students/update/'.$this->uri->segment(3)); ?>" enctype="multipart/form-data">
     <div class="form-group"> 
       <label for="email">Name:</label> 
       <input type="text" class="form-control" value="<?php echo $EDITDATA[0]->name;?>"  placeholder="Enter name" name="student_name"> 
     </div> 
     <div class="form-group"> 
       <label for="pwd">Email:</label> 
       <input type="email" class="form-control" value="<?php echo $EDITDATA[0]->email;?>"  placeholder="Enter email" name="student_email"> 
     </div> 
             
    <div class="form-group"> 
       <label for="pwd">Mobile:</label> 
       <input type="text" class="form-control" value="<?php echo $EDITDATA[0]->phone;?>"  placeholder="Enter mobile" name="student_phone"> 
     </div> 
     <div class="form-group"> 
       <label for="pwd">Mobile:</label> 
       <select class="form-control" name="student_gender">
                                                <option value="">Select</option>
                                                <option value="Male" <?php if($EDITDATA[0]->gender=="Male"){ echo "selected"; }?> >Male</option>
                                                <option value="Female" <?php if($EDITDATA[0]->gender=="Female"){ echo "selected"; } ?>>Female</option>
                                            </select>
                                            <span class="text-danger small"><?php echo form_error('student_gender'); ?></span>
     </div> 
      <div class="form-group"> 
       <label for="pwd">Image:</label> 
                                            <label class="form-label">Image</label>
                                            <input type="file" name="student_image" class="form-control" value="<?php echo set_value('student_image'); ?>">
                                            <?php
                                            if(!empty($EDITDATA[0]->image)){?>
                                                <img src="<?= base_url($EDITDATA[0]->image); ?>" width="100">

                                            <?php } ?>
                                            <span class="text-danger small"><?php echo form_error('student_image'); ?></span>
             
    
     <button type="submit" name="submit" class="btn btn-primary">Submit</button> 
   </form> 
 </div> 
   
 </body> 
 </html> 