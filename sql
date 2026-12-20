`admin`(`id`, `code`, `name`, `email`, `password`) 

`classes`(`id`, `name`)

`faculty`(`id`, `code`, `name`, `email`, `contact`, `gender`, `password`)

`subject`(`id`, `code`, `name`, `class_id`, `faculty_id`)

`student`(`id`, `code`, `name`, `email`, `contact`, `gender`, `class_id`, `password`)

`attendance`(`id`, `subject_id`, `student_id`, `session_no`, `attendance_date`, `status`, `marked_at`)

these are my table and column give me php mysql code to add edit delete 



    <?php
    else{
        // $attendance_date
        // $session_no
        // $subject_id
        $attQuery2 = "SELECT * FROM attendance WHERE attendance_date = '$attendance_date' AND session_no = '$session_no' AND subject_id = '$subject_id' ";
        $attResult2 = mysqli_query($conn, $attQuery2);
        $attTotal2 = mysqli_num_rows($attResult2);
        // $attRow = mysqli_fetch_assoc($attResult2);
        // echo $attRow['status'];
        // echo $attTotal2;
        // print_r($attRow);
        ?>
        <main>
        <div class="d-flex flex-column text-center">
            <h2><?php echo "Marking Attendance"; ?></h2>
            <h3><?php echo "Date : ". $attendance_date . " Session No : ".$session_no; ?></h3>
        </div>

        <table class="table table-dark text-center align-middle table-bordered fs-3">
            <tr>
                <th rowspan="2">Sl. no</th>
                <th rowspan="2">Student Code</th>
                <th rowspan="2">Name</th>
                <th colspan="2">Status</th>
            </tr>
            <tr>
                <th>Present</th>
                <th>Absent</th>
            </tr>

            <?php

            $sl_no = 1;

            while($attendance = mysqli_fetch_assoc($attResult2))
            {
                $attendance_status = $attendance['status'];
                // echo $attendance_status."<br>";
                $student_id = $attendance['student_id'];

                $studentQuery2 = "SELECT * FROM student WHERE id = '$student_id' ";
                $studentResult2 = mysqli_query($conn,$studentQuery2);
                $studentRow = mysqli_fetch_assoc($studentResult2);
            ?>

            <tr class="table-light align-middle fs-2">
                <td><?php echo $sl_no; ?></td>
                <td><?php echo $studentRow['code']; ?></td>
                <td><?php echo $studentRow['name']; ?></td>
                <td> <input class="attendanceStatusPresent" type="radio" name="attendance[<?php echo $attendance['student_id']; ?>]" value="Present" <?php if($attendance_status == "Present") echo "checked" ?>> </td>
                <td> <input class="attendanceStatusAbsent" type="radio" name="attendance[<?php echo $attendance['student_id']; ?>]" value="Absent" <?php if($attendance_status == "Absent") echo "checked" ?>> </td>
            </tr>
            <?php

            $sl_no++;
            }

            ?>
        </table>
    </main>

    <footer>
        <div class="save-btn">
            <button class="btn btn-success" type="submit" name="saveAttendance">Update Attendance</button>
        </div>
    </footer>
    <?php
    }
    ?>