<table class="table table-striped table-hover fill-head">
    <thead>
        <tr>
            <th>&nbsp;</th>
            <th>Título</th>
            <th>Disciplina</th>
            <th>Ano/Série</th>
            <th>Link</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($query->result() as $row) { ?>
            <tr>
                <td> 
                    <input type="radio" name="biblioteca" value="<?= $row->id; ?>"<?= ($row->id == $this->uri->rsegment(4) ? ' checked="checked"' : ''); ?> />
                </td>
                <td><?= $row->titulo; ?></td>
                <td><?= $row->disciplina; ?></td>
                <td><?= $row->anoserie; ?></td>
                <td>
                    <a href="<?= $row->link; ?>" title="<?= $row->titulo; ?>" target="_blank"><?= $row->link; ?></a>
                </td>
            </tr>
            <?php
        }
        if ($query->num_rows() == 0) {
            ?>
            <tr>
                <th colspan="5">Nenhuma biblioteca encontrada</th>
            </tr>
            <?php
        }
        ?>
        <tr>
            <th colspan="5">Total de bibliotecas: <?= $total; ?></th>
        </tr>
        <?php
        if ($query->num_rows() != $total && $query->num_rows() !== 0) {
            ?>
            <tr>
                <th colspan="5">Total de bibliotecas encontradas: <?= $query->num_rows(); ?></th>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<div class="text-center" data-html="html-biblioteca" data-query="<?= $busca; ?>">
    <?= $this->pagination->create_links(); ?>
</div>
<script>
    $(function () {
        $('.pagination li a').click(function () {
            if ($(this).attr('href') === "#")
                return false;

            videosEdunet($('#html-biblioteca'), $(this).attr('href'), $('select[name=categoria_biblioteca]').val(), $('input[name=titulo_biblioteca]').val(), $('input[name=tags_biblioteca]').val());
            return false;
        });
    });
</script>