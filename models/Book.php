<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Query;
use yii\web\UploadedFile;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $description
 * @property string $isbn
 * @property string|null $cover_path
 * @property int $created_at
 * @property int $updated_at
 *
 * @property-read Author[] $authors
 */
class Book extends ActiveRecord
{
    /** @var int[] выбранные авторы в форме */
    public array $authorIds = [];

    /**
     * @var UploadedFile|null
     */
    public $coverFile = null;

    public static function tableName(): string
    {
        return '{{%book}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => static fn () => time(),
            ],
        ];
    }

    public function safeAttributes(): array
    {
        $attrs = parent::safeAttributes();
        return array_values(array_diff($attrs, ['coverFile']));
    }

    public function rules(): array
    {
        return [
            [['title', 'year', 'isbn'], 'required'],
            [['year'], 'integer', 'min' => 1500, 'max' => (int)date('Y') + 1],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 32],
            [['cover_path'], 'string', 'max' => 255],

            [['authorIds'], 'each', 'rule' => ['integer']],
            [['authorIds'], 'validateAuthorIds'],

            [
                ['coverFile'],
                'file',
                'skipOnEmpty' => true,
                'extensions' => ['png', 'jpg', 'jpeg', 'webp', 'jfif'],
                'checkExtensionByMimeType' => false,
                'maxSize' => 5 * 1024 * 1024,
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_path' => 'Путь к обложке',
            'coverFile' => 'Фото главной страницы',
            'authorIds' => 'Авторы',
        ];
    }

    public function getAuthors(): ActiveQuery
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    public function afterFind(): void
    {
        parent::afterFind();

        $this->authorIds = (new Query())
            ->select('author_id')
            ->from('{{%book_author}}')
            ->where(['book_id' => $this->id])
            ->column();

        $this->authorIds = array_map('intval', $this->authorIds);
    }

    public function beforeValidate(): bool
    {
        $this->coverFile = UploadedFile::getInstance($this, 'coverFile');
        return parent::beforeValidate();
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->coverFile instanceof UploadedFile) {
            $dir = Yii::getAlias('@webroot/uploads/books');
            if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
                $this->addError('coverFile', 'Не удалось создать директорию uploads/books');
                return false;
            }

            $name = bin2hex(random_bytes(16)) . '.' . $this->coverFile->extension;
            $abs = $dir . DIRECTORY_SEPARATOR . $name;

            if (!$this->coverFile->saveAs($abs)) {
                $this->addError('coverFile', 'Не удалось сохранить файл');
                return false;
            }

            $this->cover_path = '/uploads/books/' . $name;
        }

        return true;
    }

    public function validateAuthorIds(string $attribute): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array)$this->$attribute))));
        if (!$ids) {
            $this->addError($attribute, 'Выберите хотя бы одного автора.');
            return;
        }

        $exists = (new Query())
            ->from('{{%author}}')
            ->where(['id' => $ids])
            ->count();

        if ((int)$exists !== count($ids)) {
            $this->addError($attribute, 'Выбраны несуществующие авторы.');
        }
    }
}
