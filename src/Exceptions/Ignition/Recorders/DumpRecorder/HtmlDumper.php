<?php

namespace Mini\Framework\Exceptions\Ignition\Recorders\DumpRecorder;

use Symfony\Component\VarDumper\Cloner\Data;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\HtmlDumper as BaseHtmlDumper;

class HtmlDumper extends BaseHtmlDumper
{
    protected ?string $dumpHeader = '';

    public function dumpVariable($variable): string
    {
        $cloner = new VarCloner;

        $clonedData = $cloner->cloneVar($variable)->withMaxDepth(3);

        return $this->dump($clonedData);
    }

    #[\Override]
    public function dump(Data $data, $output = null, array $extraDisplayOptions = []): string
    {
        return (string) parent::dump($data, true, [
            'maxDepth' => 3,
            'maxStringLength' => 160,
        ]);
    }
}
