<div id="myDIV1" style="padding:3px;">
    <div id="p_del_mess"></div>
    
    <div class="" style="width:100%; display:flex; align-items:center; margin:0px; padding:0px;">
        <div class="" style="margin:0px; flex:1; overflow:auto; padding:0px;">
            <div id="tab_pages" style="display:flex; flex-wrap:nowrap; gap:8px; align-items:center;">
                <?php 
                if(!empty($pages)): 
                    $counter = 1;
                    foreach($pages as $page): 
                ?>
                <div id="td_<?= $page['page_id']; ?>" style="display:flex; align-items:center; gap:6px;">
                    <div style="border:1px solid #ddd; padding:2px; height:40px; width:40px; background-color: <?= ($page['page_id'] == $p_id) ? '#444' : '#ccc'; ?>; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                        <div id="btn_<?= $page['page_id']; ?>" class="btn1 <?= ($page['page_id'] == $p_id) ? 'active' : ''; ?>" style="display:none;"></div>
                        <button style="font-size:21px; background:none; border:none; color:#fff; font-weight:bold; height:100%; width:100%; border-radius:50%;" 
                                onclick="Open_page('', '', '<?= $ep_id; ?>', '<?= $page['page_id']; ?>', '<?= $counter; ?>');">
                            <?= $counter; ?>
                        </button>
                    </div>
                    <button onclick="delPage('<?= $page['page_id']; ?>');" style="border:none; background:none; height:40px;">
                        <img src="<?= base_url('uploads/icon/trash_red.png'); ?>" style="height:100%;">
                    </button>
                    <input class="page_name" type="text" style="display:none;" value="<?= $page['page_id']; ?>">
                </div>
                <?php 
                    $counter++;
                    endforeach; 
                endif; 
                ?>
            </div>
        </div>
        
        <div class="" style="padding:0px 8px;">
            <table style="width:100%;">
                <tr>
                    <td style="padding:2px 2px; text-align:center; white-space: nowrap;">
                        <button class="btn1 sd" onclick="Add_page();" style="background-color:green; font-weight:bold; width:100%; height:45px; border-radius:10px; color:#fff;">
                            <img src="<?= base_url('uploads/icon/page_add.png'); ?>" style="height:30px;"> New Page
                        </button>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>