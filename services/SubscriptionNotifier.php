<?php

namespace app\services;

use app\models\Book;
use Throwable;
use Yii;
use yii\db\Query;
use yii\log\Logger;

class SubscriptionNotifier
{
    private ?SmsPilotClient $smsClient;

    public function __construct(?SmsPilotClient $smsClient)
    {
        $this->smsClient = $smsClient;
    }

    public function notifyNewBook(Book $book): void
    {
        if ($this->smsClient === null) {
            Yii::warning('SMS notify skipped: SmsPilot is not configured (empty apikey).', __METHOD__);
            return;
        }

        $authorIds = $book->authorIds;
        if (!$authorIds) {
            $authorIds = (new Query())
                ->select('author_id')
                ->from('{{%book_author}}')
                ->where(['book_id' => $book->id])
                ->column();
        }

        $authorIds = array_values(array_unique(array_filter(array_map('intval', (array)$authorIds))));
        if (!$authorIds) {
            return;
        }

        $phones = (new Query())
            ->select('phone')
            ->from('{{%author_subscription}}')
            ->where(['author_id' => $authorIds])
            ->andWhere(['not', ['phone' => null]])
            ->andWhere(['<>', 'phone', ''])
            ->groupBy('phone')
            ->column();

        if (!$phones) {
            return;
        }

        $text = $this->buildMessage($book);

        foreach ($phones as $phone) {
            $phone = (string)$phone;
            try {
                $this->smsClient->sendSms($phone, $text);
            } catch (Throwable $e) {
                Yii::getLogger()->log(
                    'SMS notify failed: ' . $e->getMessage() . ' (phone=' . $phone . ', book_id=' . $book->id . ')',
                    Logger::LEVEL_WARNING
                );
            }
        }
    }

    private function buildMessage(Book $book): string
    {
        $title = trim((string)$book->title);
        if ($title === '') {
            $title = 'без названия';
        }

        $text = "Новая книга: {$title}";

        if (mb_strlen($text, 'UTF-8') > 140) {
            $text = mb_substr($text, 0, 137, 'UTF-8') . '...';
        }

        return $text;
    }
}
