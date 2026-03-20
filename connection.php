<?php
mysqli_report(MYSQLI_REPORT_OFF);

                            $con = @mysqli_connect("localhost", "root", "", "CAP512")
                                or die("<p>Unable to connect to the database server.</p>" . "<p>Error code " . mysqli_connect_errno()
                                    . ": " . mysqli_connect_error()) . "</p>";
?>