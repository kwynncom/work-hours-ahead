<?php $showD = false && ispkwd(); ?>
<!-- Grok change request 1 below -->
<table>	
    <thead>
        <tr>
            <th></th>
            <th style='text-align: center; width: 2em; '>+d</th>
            <th style='text-align: center; width: 2em; '>+h</th>
            <th>earned to</th>
            <?php if ($showD) { ?> 
                <th>per h</th> 
                <th style='text-align: center; width: 4em; '>+days</th>
            <?php } ?>
            <th>as of</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $sum_days  = 0.0;
        $sum_hours = 0.0;

        foreach($a as $r) {  
            $sum_days  += $r['days'];
            $sum_hours += $r['hours'];
        ?>
            <tr>
                <td><?php echo(substr($r['project'], 0, 3)); ?></td>
                <td style='text-align: center; '><?php echo(sprintf('%0.1f', $r['days'])); ?></td>
                <td style='text-align: center; '><?php echo(sprintf('%0.1f', $r['hours'])); ?></td>
                <td><?php 
                    if ($showD) $fmt = 'D, M d H:i';
                    else        $fmt = 'D H:i';
                    echo date($fmt, $r['earnedTo']); 
                ?></td>
                <?php if ($showD) { ?>
                    <td><?php echo('$' . sprintf('%0.2f', $r['dph'])); ?></td>
                    <td style=''><?php echo(sprintf('%0.5f', $r['days'])); ?></td>
                <?php } ?>
                <td><?php echo(date('D H:i', $r['Ufile'])); ?></td>
            </tr>
        <?php } ?>

        <!-- === Totals row === -->
        <tr style="font-weight: bold; background-color: #e0f0ff;">
            <td>Total</td>
            <td style='text-align: center; '><?php echo sprintf('%0.1f', $sum_days);  ?></td>
            <td style='text-align: center; '><?php echo sprintf('%0.1f', $sum_hours); ?></td>
            <td>—</td>
            <?php if ($showD) { ?> 
                <td>—</td>
                <td>—</td>
            <?php } ?>
            <td>—</td>
        </tr>
    </tbody>
</table>