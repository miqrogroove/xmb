<?= $poll ?>
<table width="<?= $THEME['tablewidth'] ?>" cellspacing="<?= $THEME['borderwidth'] ?>" cellpadding="<?= $THEME['tablespace'] ?>" align="center">
<tr>
<td class="smalltxt"><a href="<?= $printable_link ?>" rel="alternate"><?= $lang['textprintver'] ?></a><?= $memcplink ?></td>
<td class="post" align="right" valign="bottom">
<?php if (! empty($newtopic_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=newthread&amp;fid=<?= $fid ?>" title="<?= $lang['altpostnewthread'] ?>"><img <?= $newtopic_src ?> border="0" alt="<?= $lang['altpostnewthread'] ?>" /></a>
<?php } ?>
<?php if (! empty($poll_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=newthread&amp;fid=<?= $fid ?>&amp;poll=yes" title="<?= $lang['textpoll'] ?>"><img <?= $poll_src ?> border="0" alt="<?= $lang['textpoll'] ?>" /></a>
<?php } ?>
<?php if (! empty($reply_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=reply&amp;tid=<?= $tid ?>" title="<?= $lang['textpostreply'] ?>"><img <?= $reply_src ?> border="0" alt="<?= $lang['textpostreply'] ?>" /></a>
<?php } ?>
</td>
</tr>
</table>
<table cellspacing="0" cellpadding="0" border="0" width="<?= $THEME['tablewidth'] ?>" align="center">
<tr>
<td bgcolor="<?= $THEME['bordercolor'] ?>">
<table border="0" cellspacing="<?= $THEME['borderwidth'] ?>" cellpadding="<?= $THEME['tablespace'] ?>" width="100%">
<?= $multipage ?>
<tr class="header">
<td width="18%"><?= $lang['textauthor'] ?> </td>
<td><?= $lang['textsubject'] ?> <?= $thread['subject'] ?></td>
</tr>
<?= $posts ?>
<?= $multipage ?>
</table>
</td>
</tr>
</table>
<table width="<?= $THEME['tablewidth'] ?>" cellspacing="<?= $THEME['borderwidth'] ?>" cellpadding="<?= $THEME['tablespace'] ?>" align="center">
<tr>
<td class="post" align="right" style="padding-top: 3px">
<?php if (! empty($newtopic_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=newthread&amp;fid=<?= $fid ?>" title="<?= $lang['altpostnewthread'] ?>"><img <?= $newtopic_src ?> border="0" alt="<?= $lang['altpostnewthread'] ?>" /></a>
<?php } ?>
<?php if (! empty($poll_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=newthread&amp;fid=<?= $fid ?>&amp;poll=yes" title="<?= $lang['textpoll'] ?>"><img <?= $poll_src ?> border="0" alt="<?= $lang['textpoll'] ?>" /></a>
<?php } ?>
<?php if (! empty($reply_src)) { ?>
 <a href="<?= $full_url ?>post.php?action=reply&amp;tid=<?= $tid ?>" title="<?= $lang['textpostreply'] ?>"><img <?= $reply_src ?> border="0" alt="<?= $lang['textpostreply'] ?>" /></a>
<?php } ?>
</td>
</tr>
<tr>
<td colspan="2"><?= $modoptions ?></td>
</tr>
</table>
<?= $quickreply ?>
