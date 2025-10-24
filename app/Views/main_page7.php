<?= $this->extend('layout/template'); ?>
<?= $this->section("content");?>

      
     
      <h1 class="pt-5 text-center"> Nejlepší týmy ve Valorantu</h1>
      <div class="container pt-5  " >
      <table class="table table-dark text-center " style="width:100%;">
        <thead>
          <tr>
            <th>Tym</th>
            <th>Region</th>
            <th>Nejlepsi Hrac</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><span class="fi fi-es"></span>G2 Esports </td>
            <td>VCT Americas</td>
            <td>jawgemo</td>
          </tr>
          <tr>
            <td><span class="fi fi-sg"></span>Paper Rex</td>
            <td>VCT Pacific</td>
            <td>something</td>
          </tr>
          <tr>
            <td><span class="fi fi-id"></span>Rex Regum Qeon</td>
            <td>VCT Pacific</td>
            <td>Monyet</td>
          </tr>
        </tbody>
      </table>
<?= $this->endSection();?>