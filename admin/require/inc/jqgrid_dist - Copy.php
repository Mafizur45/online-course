<?php

class jqgrid {

    var $options = array();
    var $actions = array();
    var $events = array();
    var $table;
    var $select_command;
    var $con;

    function __construct($con = null) {

        $this->con = $con;

        $this->options["datatype"] = "json";
        $this->options["rowNum"] = 20;
        $this->options["width"] = 900;
        $this->options["height"] = 460;
        $this->options["rowList"] = array(20, 35, 50);
        $this->options["viewrecords"] = true;
        $this->options["scrollrows"] = true;
        $this->options["cellEdit"] = true;
        $this->options["scroll"] = 0;
        $this->options["sortable"] = true;

        $this->actions["showhidecolumns"] = true;
        $this->actions["autofilter"] = true;
        $this->actions["export"] = false;
    }

    function set_options($options) {
        $this->options = array_merge($this->options, $options);
    }

    function set_actions($actions) {
        $this->actions = array_merge($this->actions, $actions);
    }

    function set_events($events) {
        $this->events = $events;
    }

    function set_columns($columns = null) {

        if (!$this->table && !$this->select_command)
            die("Please specify table or select command");

        if (!$this->select_command)
            $this->select_command = "SELECT * FROM " . $this->table;

        $sql = $this->select_command . " LIMIT 0";

        $result = mysqli_query($this->con, $sql)
        or die(mysqli_error($this->con));

        $field_count = mysqli_num_fields($result);

        $db_columns = array();

        for ($i = 0; $i < $field_count; $i++) {

            $fieldinfo = mysqli_fetch_field_direct($result, $i);

            $db_columns[] = $fieldinfo->name;
        }

        if (!$columns) {

            foreach ($db_columns as $c) {

                $col = array();

                $col["title"] = ucwords(str_replace("_", " ", $c));
                $col["name"] = $c;
                $col["index"] = $c;
                $col["editable"] = true;

                $final[] = $col;
            }

            $columns = $final;
        }

        $this->options["colModel"] = $columns;

        foreach ($columns as $c) {

            $this->options["colNames"][] = $c["title"];
        }
    }

    function render($grid_id) {

        if (!$this->options["colNames"])
            $this->set_columns();

        if ($_POST['oper']) {

            $oper = $_POST['oper'];

            $id = $_POST['id'];

            switch ($oper) {

                case "add":

                    unset($_POST['id']);
                    unset($_POST['oper']);

                    $keys = array();
                    $values = array();

                    foreach ($_POST as $k => $v) {

                        $keys[] = $k;
                        $values[] = "'" . mysqli_real_escape_string($this->con, $v) . "'";
                    }

                    $sql = "INSERT INTO {$this->table}
                    (" . implode(",", $keys) . ")
                    VALUES
                    (" . implode(",", $values) . ")";

                    mysqli_query($this->con, $sql)
                    or die(mysqli_error($this->con));

                    break;

                case "edit":

                    unset($_POST['id']);
                    unset($_POST['oper']);

                    $update = array();

                    foreach ($_POST as $k => $v) {

                        $v = mysqli_real_escape_string($this->con, $v);

                        $update[] = "$k='$v'";
                    }
						$pk ="sl";
                    //$pk = $this->options["colModel"][0]["name"];

                    $sql = "UPDATE {$this->table}
                    SET " . implode(",", $update) . "
                    WHERE $pk='$id'";

                    mysqli_query($this->con, $sql)
                    or die(mysqli_error($this->con));

                    break;

                case "del":
					$pk ="sl";
                  //  $pk = $this->options["colModel"][0]["name"];

                    $sql = "DELETE FROM {$this->table}
                    WHERE $pk='$id'";

                    mysqli_query($this->con, $sql)
                    or die(mysqli_error($this->con));

                    break;
            }

            die;
        }

        if ($_GET['page']) {

            $page = $_GET['page'];
            $limit = $_GET['rows'];
            $sidx = $_GET['sidx'];
            $sord = $_GET['sord'];

            if (!$sidx)
                $sidx = 1;

            $count_sql = "SELECT COUNT(*) as count FROM {$this->table}";
		 
            $count_res = mysqli_query($this->con, $count_sql);

            $count_row = mysqli_fetch_array($count_res, MYSQLI_ASSOC);

            $count = $count_row['count'];

            $total_pages = ($count > 0)
                ? ceil($count / $limit)
                : 0;

            if ($page > $total_pages)
                $page = $total_pages;

            $start = $limit * $page - $limit;

            if ($start < 0)
                $start = 0;

            $sql = "SELECT * FROM {$this->table}
            ORDER BY $sidx $sord
            LIMIT $start, $limit";

            $result = mysqli_query($this->con, $sql)
            or die(mysqli_error($this->con));

            $response = new stdClass();

            $response->page = $page;
            $response->total = $total_pages;
            $response->records = $count;

            $i = 0;

            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {

                $response->rows[$i] = $row;

                $i++;
            }

            echo json_encode($response);

            die;
        }

        $this->options["pager"] = "#".$grid_id."_pager";

        $this->options["jsonReader"] = array(
            "repeatitems" => false,
            "id" => "0"
        );

        $json = json_encode($this->options);

        ob_start();
        ?>

        <table id="<?php echo $grid_id ?>"></table>

        <div id="<?php echo $grid_id ?>_pager"></div>

        <script>

        jQuery(document).ready(function(){

            jQuery("#<?php echo $grid_id ?>").jqGrid(<?php echo $json ?>);

            jQuery("#<?php echo $grid_id ?>").jqGrid(
                'navGrid',
                '#<?php echo $grid_id ?>_pager',
                {
                    edit:true,
                    add:true,
                    del:true
                },
                {},
                {},
                {
                    onclickSubmit:function(params, postdata){

                        return confirm("Are you sure to delete?");
                    }
                }
            );

            jQuery("#<?php echo $grid_id ?>")
            .jqGrid('filterToolbar',
            {
                stringResult:true,
                searchOnEnter:false
            });

        });

        </script>

        <?php

        return ob_get_clean();
    }
}
?>